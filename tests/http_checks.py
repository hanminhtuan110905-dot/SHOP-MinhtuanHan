import subprocess,os,time,urllib.request,urllib.parse,http.cookiejar,re,concurrent.futures,json
root=str(__import__('pathlib').Path(__file__).resolve().parent.parent);os.chdir(root);php=os.getenv('PHP_BINARY','php');project=root
assert os.getenv('DB_DATABASE','').endswith('_test'), 'Use isolated *_test DB only'
def run_php(code):
 return subprocess.check_output([php,'-r',code],text=True)
fixture_path=os.getenv('TEST_FIXTURE_PATH',__import__('tempfile').gettempdir()+'/mth-test-fixture.json');fixture=json.load(open(fixture_path))
with concurrent.futures.ThreadPoolExecutor() as pool:
 results=list(pool.map(lambda _:subprocess.check_output([php,project+'/tests/race_worker.php',fixture_path],text=True),range(2)))
assert sum(x.startswith('CREATED') for x in results)==1,results
assert sum(x=='REJECTED' for x in results)==1,results
print('PASS concurrent last-stock checkout: one accepted, one rejected')
server=subprocess.Popen([php,'-S','127.0.0.1:'+os.getenv('HTTP_TEST_PORT','8088'),'-t',project],stdout=open(__import__('tempfile').gettempdir()+'/mth-http-test.log','w'),stderr=subprocess.STDOUT)
time.sleep(.6)
base='http://127.0.0.1:'+os.getenv('HTTP_TEST_PORT','8088')+'/'
jar=http.cookiejar.CookieJar();op=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
def req(path,data=None):
 try:
  r=op.open(base+path,urllib.parse.urlencode(data).encode() if data is not None else None);return r.status,r.read().decode(),r.geturl()
 except urllib.error.HTTPError as e:return e.code,e.read().decode(),e.geturl()
def check(ok,label):
 assert ok,label
 print('PASS '+label)
def token(html):return re.search('name="csrf_token" value="([a-f0-9]+)"',html).group(1)
try:
 for path in ['index.php','index.php?action=catalog','index.php?action=product&id='+str(fixture['product_id']),'index.php?action=login','index.php?action=register','index.php?action=cart']:
  status,body,_=req(path);check(status==200 and 'Fatal error' not in body,'render '+path)
 status,h,_=req('index.php?action=wishlist')
 check(status==200 and 'id="savedGrid"' in h and 'public/js/favorites.js' in h,'wishlist renders on its own route')
 pid=str(fixture['product_id'])
 status,h,_=req('index.php?action=wishlist&ids='+pid+','+pid)
 check(status==200 and h.count('data-card-id=')==1 and '90.000 ₫' in h,'saved products use current sale price without duplicates')
 check(req('index.php?action=wishlist&ids=1,no')[0]==422 and req('index.php?action=wishlist&ids='+','.join(['1']*51))[0]==422,'wishlist validates IDs and limits batch size')
 status,h,_=req('index.php?action=men&q=Atelier')
 import html
 tabs=re.search(r'<nav[^>]*class="catalog-tabs".*?</nav>',h,re.S)
 links=re.findall(r'href="([^"]+)"',tabs.group(0)) if tabs else []
 queries=[urllib.parse.parse_qs(urllib.parse.urlsplit(html.unescape(link)).query) for link in links]
 check(status==200 and any(q.get('gender')==['men'] and q.get('type')==['shoes'] and q.get('q')==['Atelier'] for q in queries),'category tabs retain gender and search')
 check('name="q" value="Atelier"' in h,'filter form retains search text')
 check(req('index.php?action=unknown')[0]==404,'unknown route 404')
 check(req('index.php?action=add-cart&id=1')[0]==405,'GET cart mutation denied')
 check(req('index.php?action=place-order',{'csrf_token':'forged'})[0]==419,'checkout forged CSRF denied')
 check('login' in req('index.php?action=dashboard')[2],'anonymous admin redirected to login')
 status,h,_=req('index.php?action=register');t=token(h)
 email='http-'+str(time.time_ns())+'@example.invalid'
 status,h,url=req('index.php?action=register-submit',{'csrf_token':t,'full_name':'HTTP Test','email':email,'phone':'0900000000','password':'TestOnlyPassword123','password_confirmation':'TestOnlyPassword123'})
 check(status==200 and 'action=account' in url,'registration and authenticated account')
 check(req('index.php?action=dashboard')[0]==403,'regular user cannot access admin')
 check(req('index.php?action=order-detail&id=1')[0]==404,'other customer order denied')
 status,h,_=req('index.php?action=account');t=token(h)
 check(req('index.php?action=account-update',{'csrf_token':t,'full_name':'Updated HTTP Test','phone':'0900000001'})[0]==200,'profile update')
 check(req('index.php?action=logout')[0]==405,'GET logout denied')
 check(req('index.php?action=logout',{'csrf_token':t})[0]==200,'POST logout')
 status,h,_=req('index.php?action=login');t=token(h)
 check('action=account' in req('index.php?action=login-submit',{'csrf_token':t,'email':email,'password':'TestOnlyPassword123'})[2],'login after logout')
 # replenish isolated variant and test browser cart/checkout
 run_php('require "config/database.php";$d=(new Database())->connect();$d->exec("UPDATE product_variants SET stock=4 WHERE id='+str(fixture['variant_id'])+'");')
 status,h,_=req('index.php?action=product&id='+str(fixture['product_id']));t=token(h)
 check('type="radio" name="variant_id"' in h and 'data-stock="4"' in h and 'id="cartDrawer"' in h,'size stock and cart drawer rendered')
 status,h,_=req('index.php?action=add-cart',{'csrf_token':t,'variant_id':fixture['variant_id'],'quantity':'1.5'})
 check('role="alert"' in h and 'data-count="0"' in h,'reject fractional quantities without changing cart')
 status,h,_=req('index.php?action=add-cart',{'csrf_token':t,'variant_id':fixture['variant_id'],'quantity':1})
 check(status==200 and 'Test product' in h,'HTTP add selected size to cart')
 status,h,_=req('index.php?action=update-cart',{'csrf_token':t,'qty['+str(fixture['variant_id'])+']':2})
 check(status==200 and 'value="2"' in h,'HTTP update cart')
 check('data-count="2"' in h and 'data-total>180.000 ₫' in h,'cart counts units and uses sale price')
 status,h,_=req('index.php?action=add-cart',{'csrf_token':t,'variant_id':fixture['variant_id'],'quantity':3})
 check('role="alert"' in h and 'data-count="2"' in h,'additional quantity cannot exceed remaining stock')
 status,h,url=req('index.php?action=update-cart',{'csrf_token':t,'qty['+str(fixture['variant_id'])+']':2,'next':'checkout'})
 check('action=checkout' in url and 'Cỡ M · Số lượng 2' in h and h.index('180.000 ₫')<h.index('>Đặt hàng<'),'order review before submit with correct size, quantity and total')
 status,h,_=req('index.php?action=checkout');t=token(h);key=re.search('name="checkout_key" value="([a-f0-9]+)"',h).group(1)
 status,h,url=req('index.php?action=place-order',{'csrf_token':t,'checkout_key':key,'customer_name':'HTTP Buyer','email':email,'phone':'0900000000','address':'Test address only','payment_method':'COD','amount':1})
 check(status==200 and 'order-success' in url and 'pending' in h,'HTTP COD checkout with forged amount ignored')
 req('index.php?action=logout',{'csrf_token':t})
 status,h,_=req('index.php?action=login');t=token(h)
 status,h,_=req('index.php?action=login-submit',{'csrf_token':t,'email':fixture['admin_email'],'password':'TestOnlyPassword123'})
 for path in ['dashboard','admin-orders','admin-customers','admin','edit&id='+str(fixture['product_id'])]:
  check(req('index.php?action='+path)[0]==200,'admin render '+path)
 status,h,_=req('index.php?action=edit&id='+str(fixture['product_id']));t=token(h)
 # Multipart upload with malicious extension/content must be rejected server-side.
 boundary='MTHboundary';parts=[]
 for k,v in {'csrf_token':t,'category_id':1,'name':'Upload Test','price':1000,'quantity':0}.items():parts.append('--'+boundary+'\r\nContent-Disposition: form-data; name="'+k+'"\r\n\r\n'+str(v)+'\r\n')
 parts.append('--'+boundary+'\r\nContent-Disposition: form-data; name="image"; filename="shell.php"\r\nContent-Type: image/jpeg\r\n\r\n<?php echo 1; ?>\r\n--'+boundary+'--\r\n')
 try:op.open(urllib.request.Request(base+'index.php?action=store',data=''.join(parts).encode(),headers={'Content-Type':'multipart/form-data; boundary='+boundary}));raise AssertionError('unsafe upload accepted')
 except urllib.error.HTTPError as e:check(e.code==422,'unsafe upload rejected')
 check(req('public/css/style.css')[0]==200,'portable CSS asset')
 # Valid image and CRUD use isolated test data only.
 import io
 from PIL import Image
 b=io.BytesIO();Image.new('RGB',(4,4),'white').save(b,format='PNG')
 parts=[]
 for k,v in {'csrf_token':t,'category_id':1,'name':'HTTP CRUD Test','price':120000,'quantity':0,'is_active':1,'sale_price':100000}.items():parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="'+k+'"\r\n\r\n'+str(v)+'\r\n').encode())
 parts.append(('--'+boundary+'\r\nContent-Disposition: form-data; name="image"; filename="test.png"\r\nContent-Type: image/png\r\n\r\n').encode()+b.getvalue()+('\r\n--'+boundary+'--\r\n').encode())
 r=op.open(urllib.request.Request(base+'index.php?action=store',data=b''.join(parts),headers={'Content-Type':'multipart/form-data; boundary='+boundary}));check(r.status==200,'valid image and admin create product')
 new_id=int(run_php('require "config/database.php";echo (new Database())->connect()->query("SELECT MAX(id) FROM products")->fetchColumn();'))
 status,h,_=req('index.php?action=edit&id='+str(new_id))
 check(status==200 and 'name="sale_price" value="100000"' in h,'edit form displays sale price as whole dong')
 check(req('index.php?action=update',{'csrf_token':t,'id':new_id,'category_id':1,'name':'HTTP CRUD Updated','price':120000,'quantity':99999,'is_active':1,'sale_price':100000})[0]==200,'admin edit product')
 check(req('index.php?action=admin-stock',{'csrf_token':t,'product_id':new_id,'size':'XL','delta':3})[0]==200,'admin add actual size stock')
 status,h,_=req('index.php?action=admin-stock',{'csrf_token':t,'product_id':new_id,'size':'XL','delta':-4})
 check(status==200 and 'Không thể cập nhật tồn kho' in h and 'XL: 3' in h,'rejected stock change visible on edit page')
 check(req('index.php?action=admin-stock',{'csrf_token':t,'product_id':new_id,'size':'INVALID','delta':3})[0]==422,'invalid size rejected')
 check(req('index.php?action=delete',{'csrf_token':t,'id':new_id})[0]==200 and req('index.php?action=product&id='+str(new_id))[0]==404,'admin stop sale preserves product and hides storefront')
 status,h,_=req('index.php?action=wishlist&ids='+str(new_id))
 check(status==200 and 'data-card-id' not in h,'withdrawn product excluded from wishlist')
 check(req('index.php?action=sitemap')[0]==200,'sitemap response')
 # Persistent limiter must survive a new session.
 for j in range(10):
  temp=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
  h=temp.open(base+'index.php?action=login').read().decode();ct=token(h)
  try:temp.open(base+'index.php?action=login-submit',urllib.parse.urlencode({'csrf_token':ct,'email':'rate-test@example.invalid','password':'wrong-password'}).encode()).read()
  except urllib.error.HTTPError as e:assert e.code==429
 temp=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()));h=temp.open(base+'index.php?action=login').read().decode();ct=token(h)
 try:temp.open(base+'index.php?action=login-submit',urllib.parse.urlencode({'csrf_token':ct,'email':'rate-test@example.invalid','password':'wrong-password'}).encode());raise AssertionError('rate limit bypass')
 except urllib.error.HTTPError as e:check(e.code==429,'DB login limiter survives new sessions')
 print('Browser layout checks are separate from this HTTP suite.')
finally:server.terminate();server.wait()
