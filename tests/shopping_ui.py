"""Optional browser checks against the local demo seed. See tests/README.md."""
import os
from playwright.sync_api import expect, sync_playwright

if not os.getenv('DB_DATABASE', '').endswith('_test'):
    raise SystemExit('Use the local test environment only.')
url = 'http://127.0.0.1:18089/index.php'


def check_shopping(browser, width):
    context = browser.new_context(
        viewport={'width': width, 'height': 844},
        is_mobile=width < 600, has_touch=width < 600, locale='vi-VN'
    )
    page = context.new_page()
    page.set_default_timeout(7000)
    errors = []
    page.on('pageerror', lambda error: errors.append(str(error)))
    find = page.locator

    def check_width():
        assert page.evaluate("""() => {
            const items = [document.documentElement, ...document.querySelectorAll('dialog[open],.drawer-content')];
            return items.every(el => el.scrollWidth <= el.clientWidth + 1);
        }"""), (width, page.url)

    page.goto(url)
    check_width()
    page.wait_for_function('() => document.querySelector("video").currentTime > 0.4')
    assert find('video').evaluate("""v => v.videoWidth === 1920 && v.videoHeight === 1080
        && !v.paused && v.autoplay && v.muted && v.loop && v.playsInline""")

    card = find('[data-card-id]').first
    product_id = card.get_attribute('data-card-id')
    card.locator('[data-wish]').click()
    page.goto(url + '?action=catalog')
    check_width()
    expect(find(f'[data-wish="{product_id}"]')).to_have_attribute('aria-pressed', 'true')
    find('.saved-link').click()
    expect(find('#savedGrid article')).to_have_count(1)
    page.reload()
    expect(find('#savedGrid article')).to_have_count(1)
    check_width()
    find('#savedGrid [data-wish]').click()
    expect(find('#savedGrid article')).to_have_count(0)

    # Use the seeded shirt by name, independent of its database ID.
    page.goto(url + '?action=catalog')
    page.get_by_role('link', name='Áo thun nam', exact=True).first.click()
    find('#productWishlist').click()
    page.reload()
    expect(find('#productWishlist')).to_have_attribute('aria-pressed', 'true')
    find('.product-add-bag').click()
    expect(find('dialog')).not_to_be_visible()
    find('.size-list input').nth(1).check()
    find('[data-step="1"]').click()
    expect(find('[data-line-total]')).to_have_text('398.000 ₫')
    check_width()
    find('.product-add-bag').click()
    expect(find('dialog .basket-row')).to_have_count(1)
    expect(find('dialog [data-total]')).to_have_text('398.000 ₫')
    check_width()
    find('dialog [data-step="1"]').click()
    find('dialog [data-step="1"]').click()
    expect(find('dialog [data-step="1"]')).to_be_disabled()
    expect(find('dialog [data-total]')).to_have_text('796.000 ₫')
    expect(find('.bag-count')).to_have_text('4')
    page.keyboard.press('Escape')
    expect(find('dialog')).not_to_be_visible()
    find('.bag-link').click()
    expect(find('dialog [data-total]')).to_have_text('796.000 ₫')
    find('dialog [data-step="-1"]').click()
    expect(find('.bag-count')).to_have_text('3')
    find('.drawer-bottom a').click()
    expect(find('.basket-form [data-total]')).to_have_text('597.000 ₫')
    check_width()

    # Clicking immediately after editing must save the field on the first click.
    find('.basket-row input').fill('2')
    expect(find('[data-total]')).to_have_text('398.000 ₫')
    find('.basket-next').click()
    page.wait_for_url('**action=checkout')
    expect(find('.review-line')).to_contain_text('Cỡ M · Số lượng 2')
    expect(find('.review-line')).to_contain_text('398.000 ₫')
    assert find('.order-review .basket-next').bounding_box()['y'] > find('.review-line').bounding_box()['y']
    check_width()
    page.goto(url + '?action=cart')
    find('.basket-remove').click()
    expect(find('.empty-basket')).to_be_visible()
    page.reload()
    expect(find('.empty-basket')).to_be_visible()
    assert not errors, errors
    context.close()
    print('PASS browser shopping flow', width)


with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=os.getenv('CHROMIUM_PATH'))
    for width in (320, 390, 1440):
        check_shopping(browser, width)
    browser.close()
