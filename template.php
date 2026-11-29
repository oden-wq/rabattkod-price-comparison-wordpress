<?php
/** Frontend template. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<header><span class="eyebrow">RABATTKOD.TIPS · WORDPRESS TOOLS</span><h2>Compare the price you actually pay</h2><p>Compare offers after discounts and shipping, including the price per item. Use the same currency and equivalent products for every offer.</p></header>
<form method="dialog" data-id="comparison" novalidate><section><h3>Your offers</h3><label>Currency label<input data-id="currency" value="SEK" maxlength="12" required style="max-width:200px"></label><p class="hint">Enter tax-inclusive prices. A percentage or fixed discount applies once to the whole item subtotal, before shipping. Only enter a discount if your purchase meets its conditions. This tool does not check coupon validity or combine coupons.</p><div data-id="offers"></div><button type="button" data-id="add" class="secondary">Add offer</button></section>
<section><h3>Comparison</h3><p data-id="error" class="error" role="status"></p><div class="results"><table><caption>Totals and unit prices</caption><thead><tr><th scope="col">Offer</th><th scope="col">Quantity</th><th scope="col">Discount</th><th scope="col">Total</th><th scope="col">Per item</th></tr></thead><tbody data-id="results"></tbody></table></div><p data-id="winner" aria-live="polite"></p><p class="hint">Lowest unit price is not always the lowest total spend. Compare product sizes and quality separately. Displayed amounts are rounded to two decimals; shops may use different rounding rules.</p><button type="button" data-id="export" disabled>Download CSV</button><button type="button" class="secondary" data-id="print">Print comparison</button></section></form>


<noscript><p>This tool requires JavaScript. Enable it to calculate, edit or download results.</p></noscript>
