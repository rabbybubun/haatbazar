/* HaatBazar UCSS-proof styles.
   Cache plugins (e.g. LiteSpeed UCSS) generate "used CSS" from the static
   HTML, so rules for elements this script creates at runtime (Buy Now
   buttons, variation pills, Save pill, wishlist heart, discount badge,
   carousel arrows, review summary, drawer categories) and for states it
   toggles (.is-open, .is-active, .is-selected, .is-visible) get stripped
   from optimised guest pages. Injecting those rules from JS guarantees
   they apply regardless of CSS optimisation. style.css keeps the same
   rules for first paint / no-JS; this block is the safety net. */
(function () {
	'use strict';
	if (document.getElementById('hb-js-styles')) { return; }
	var style = document.createElement('style');
	style.id = 'hb-js-styles';
	style.textContent = '/* v8 UCSS-proof styles for JS-created elements */\n.hb-discount-badge{position:absolute;top:20px;right:20px;z-index:6;background:var(--wp--preset--color--sale,#E02424);color:#fff;border-radius:999px;font-weight:800;font-size:.78rem;padding:5px 11px;letter-spacing:.02em;pointer-events:none;box-shadow:0 4px 12px rgba(224,36,36,.35)}\nli.hb-has-discount .wc-block-components-product-sale-badge,li.hb-has-discount span.onsale{display:none!important}\n.hb-price-row{display:flex;align-items:center;justify-content:space-between;gap:.5rem;width:100%;min-width:0}\n.hb-price-row .wc-block-components-product-price,.hb-price-row .price{margin:0;min-width:0}\n.hb-save-text{display:inline-block;margin:0;background:var(--wp--preset--color--surface,#F3F7F4);color:var(--wp--preset--color--primary,#0B6E4F);border:1px solid var(--wp--preset--color--border,#DCE6DF);border-radius:999px;padding:2px 9px;font-size:.76rem;font-weight:800;white-space:nowrap}\n.hb-wishlist-btn{position:absolute!important;top:20px;left:20px;z-index:6;margin:0!important;line-height:1}\n.hb-wishlist-btn a{display:flex!important;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;background:#fff;box-shadow:0 4px 14px rgba(16,32,26,.20);color:#54626f;text-decoration:none!important;font-size:18px;line-height:1;transition:color .18s ease,transform .15s ease,box-shadow .18s ease}\n.hb-wishlist-btn a svg{display:block;width:18px;height:18px;margin:auto}\n.hb-wishlist-btn a:hover{color:#E02424;transform:scale(1.1);box-shadow:0 6px 18px rgba(16,32,26,.24)}\n.hb-wishlist-btn a.is-active,.hb-wishlist-btn a:active{color:#E02424}\n.hb-wishlist-btn a:hover svg path,.hb-wishlist-btn a.is-active svg path,.hb-wishlist-btn a:active svg path{fill:#E02424;stroke:#E02424}\n.hb-card-actions{display:flex;gap:.5rem;width:100%;margin-top:auto}\n.hb-card-actions>*{flex:1 1 0;min-width:0;margin-top:0!important}\n.hb-card-actions .wc-block-components-product-button .wc-block-components-button{width:100%}\n.hb-card-actions .wc-block-components-product-button{display:flex!important;width:100%}.hb-card-actions .wc-block-components-product-button__button,.hb-card-actions .wc-block-components-button{flex:1 1 auto;width:100%!important}\n.hb-card-actions .added_to_cart,.hb-card-actions .wc-block-components-product-button__view-cart{display:none!important}\n.hb-buy-now{display:inline-flex;align-items:center;justify-content:center;background:#F5A300;color:#1c1200!important;border-radius:999px;font-weight:800;text-decoration:none!important;padding:.65rem 1rem;font-size:.92rem;white-space:nowrap;transition:background .2s ease,transform .15s ease;box-sizing:border-box}\n.hb-buy-now:hover{background:#d98e00;color:#1c1200!important}\n.hb-buy-now:active{transform:scale(.98)}\n.hb-buy-now.is-disabled{opacity:.45;pointer-events:none}\nform.cart .hb-buy-now{padding:.85rem 1.6rem;font-size:1rem;vertical-align:middle;margin-left:.5rem}\n.woocommerce div.product form.cart{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center}\n.woocommerce div.product form.cart .variations{flex:1 1 100%}\n.woocommerce div.product form.cart .single_variation_wrap{flex:1 1 100%}\n.woocommerce div.product form.cart .woocommerce-variation-add-to-cart{display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;width:100%}\n.woocommerce div.product form.cart .button{flex:1 1 auto}\n.woocommerce div.product form.cart .hb-buy-now{flex:1 1 auto;margin-left:0}\n.hb-card-actions .wc-block-components-button,.hb-card-actions a.button,.hb-card-actions .hb-buy-now{height:44px;align-items:center;justify-content:center;white-space:nowrap!important;font-size:.88rem;padding:.5rem .4rem;line-height:1;box-sizing:border-box;text-align:center}\n.hb-card-actions .wc-block-components-button span,.hb-card-actions a.button span{white-space:nowrap!important}\n.hb-card-actions .wc-block-components-product-button__button{width:100%;height:44px;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;white-space:nowrap!important;font-size:.88rem;padding:.5rem .4rem;line-height:1}\n.hb-variation-pills{display:flex;flex-wrap:wrap;gap:.5rem}\n.hb-variation-pill{display:inline-flex;align-items:center;gap:.45rem;border:1.5px solid var(--wp--preset--color--border,#DCE6DF);background:#fff;color:var(--wp--preset--color--dark,#10201A);border-radius:999px;padding:.5rem 1rem;font:inherit;font-weight:700;cursor:pointer;transition:border-color .15s ease,background .15s ease,color .15s ease}\n.hb-variation-pill:hover{border-color:var(--wp--preset--color--primary,#0B6E4F)}\n.hb-variation-pill.is-selected{background:var(--wp--preset--color--primary,#0B6E4F);border-color:var(--wp--preset--color--primary,#0B6E4F);color:#fff}\n.hb-variation-pill:disabled{opacity:.4;cursor:not-allowed;text-decoration:line-through}\n.hb-swatch{width:18px;height:18px;border-radius:50%;border:1px solid rgba(16,32,26,.25);flex:0 0 auto}\n.hb-carousel-nav{display:flex;gap:.45rem;flex:0 0 auto;margin-left:auto}\n.hb-carousel-btn{flex:0 0 auto;width:40px;height:40px;border-radius:50%;border:1px solid var(--wp--preset--color--border,#DCE6DF);background:#fff;color:var(--wp--preset--color--primary,#0B6E4F);font-size:1.25rem;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s ease,color .2s ease,opacity .2s ease}\n.hb-carousel-btn:hover{background:var(--wp--preset--color--primary,#0B6E4F);color:#fff}\n.hb-carousel-btn:disabled{opacity:.35;cursor:default}\n.hb-carousel-btn:disabled:hover{background:#fff;color:var(--wp--preset--color--primary,#0B6E4F)}\n.hb-carousel.is-dragging{cursor:grabbing;scroll-snap-type:none;scroll-behavior:auto}\n.hb-hero-arrow{flex:0 0 auto;position:absolute;top:50%;transform:translateY(-50%);z-index:4;width:42px;height:42px;border-radius:50%;border:0;background:rgba(255,255,255,.92);color:var(--wp--preset--color--primary,#0B6E4F);font-size:1.4rem;cursor:pointer;box-shadow:0 4px 14px rgba(16,32,26,.22);display:flex;align-items:center;justify-content:center}\n.hb-hero-arrow:hover{background:#fff}\n.hb-hero-prev{left:14px}.hb-hero-next{right:14px}\n.hb-hero-dots .hb-dot-active{color:var(--wp--preset--color--accent,#F5A300)}\n.hb-cat-dropdown.is-open .hb-cat-panel{opacity:1;visibility:visible;transform:none}\n.hb-review-summary{display:flex;gap:2rem;align-items:center;flex-wrap:wrap;border:1px solid var(--wp--preset--color--border,#DCE6DF);border-radius:14px;background:var(--wp--preset--color--surface,#F3F7F4);padding:1.25rem 1.5rem;margin:0 0 1.5rem}\n.hb-review-summary .hb-avg{font-size:2.6rem;font-weight:800;line-height:1;color:var(--wp--preset--color--dark,#10201A)}\n.hb-review-summary .hb-avg-stars{color:#F5A300;font-size:1.2rem;letter-spacing:.15em}\n.hb-review-summary .hb-avg-count{color:var(--wp--preset--color--muted,#52635A);font-size:.9rem;font-weight:600}\n.hb-rating-bars{flex:1 1 220px;min-width:200px}\n.hb-rating-bar{display:flex;align-items:center;gap:.6rem;font-size:.82rem;font-weight:700;color:var(--wp--preset--color--muted,#52635A);margin:.22rem 0}\n.hb-rating-bar .hb-bar{flex:1;height:8px;border-radius:99px;background:#DCE9E1;overflow:hidden}\n.hb-rating-bar .hb-bar span{display:block;height:100%;background:#F5A300;border-radius:99px}\n.hb-avatar-initial{width:52px;height:52px;border-radius:50%;background:var(--wp--preset--color--primary,#0B6E4F);color:#fff;font-weight:800;font-size:1.3rem;display:flex;align-items:center;justify-content:center;flex:0 0 auto}\n.hb-menu-label{line-height:1}\n.hb-drawer-cats{margin-top:1.4rem;border-top:1px solid var(--wp--preset--color--border,#DCE6DF);padding-top:1rem;width:100%}\n.hb-drawer-cats h3{margin:0 0 .5rem;font-size:.85rem;text-transform:uppercase;letter-spacing:.08em;color:var(--wp--preset--color--muted,#52635A)}\n.hb-drawer-cats .hb-cat-row a{display:flex;align-items:center;gap:.7rem;padding:.6rem .4rem;border-bottom:1px solid var(--wp--preset--color--border,#DCE6DF);border-radius:0;color:var(--wp--preset--color--dark,#10201A);text-decoration:none;font-weight:600}\n.hb-drawer-cats .hb-cat-row img{width:30px;height:30px;object-fit:contain;background:var(--wp--preset--color--surface,#F3F7F4);border-radius:50%;padding:5px;flex:0 0 auto}\n.hb-no-results-fallback{display:none}\n.hb-no-results-fallback.is-visible{display:block}\n.wc-block-mini-cart__drawer .wc-block-components-drawer__content{padding:1.5rem 1.25rem 1.25rem}\n.wc-block-mini-cart__drawer .wc-block-mini-cart__title{margin:0 2.5rem 1rem 0;padding-top:.25rem;line-height:1.3}\n.wc-block-components-drawer__close{top:1.1rem;right:1.1rem}\n.wc-block-mini-cart__drawer .wc-block-components-drawer__close-wrapper{padding:0}\nhtml{min-height:100%}\nbody{display:flex;flex-direction:column;min-height:100vh;min-height:100dvh}\n.wp-site-blocks{display:flex;flex-direction:column;flex:1 0 auto;width:100%}\n.wp-site-blocks>*{width:100%}\n.wp-site-blocks>*:last-child{margin-top:auto;margin-bottom:0}\n.hb-footer{margin-bottom:0!important}\n@media(max-width:781px){\n .hb-price-row{gap:.35rem}\n .hb-price-row .wc-block-components-product-price,.hb-price-row .price{flex-wrap:nowrap;font-size:.8rem;gap:.25rem;white-space:nowrap}\n .hb-price-row .wc-block-components-product-price del,.hb-price-row .price del{font-size:.68rem}\n .hb-save-text{font-size:.62rem;padding:2px 5px}\n .hb-card-actions{gap:.4rem}\n .hb-card-actions .wc-block-components-button,.hb-card-actions a.button,.hb-card-actions .hb-buy-now{height:40px;font-size:.72rem!important;padding:.4rem .15rem!important;line-height:1.15;white-space:nowrap}\n .hb-card-actions .wc-block-components-product-button__button{height:40px;font-size:.72rem;padding:.4rem .15rem;line-height:1.15;white-space:nowrap}\n body.single-product form.cart .hb-buy-now{flex:1;margin-left:0;padding:.8rem .4rem;font-size:.92rem}\n body.single-product form.cart .button{flex:1}\n .woocommerce div.product form.cart .quantity{flex:0 0 auto}\n .woocommerce div.product form.cart .button{flex:1 1 0;min-width:0;padding:.8rem .4rem}\n .woocommerce div.product form.cart .hb-buy-now{flex:1 1 0;min-width:0}\n .hb-review-summary{gap:1rem}\n .wp-block-navigation__responsive-container.is-menu-open{left:auto;right:0;width:min(86vw,340px);background:#fff;padding:4.2rem 1.25rem 2rem;box-shadow:-18px 0 44px rgba(16,32,26,.22),0 0 0 100vmax rgba(16,32,26,.45);overflow-y:auto;z-index:999;top:0}\n .wp-block-navigation__responsive-container-close{position:absolute;top:1rem;right:1.25rem;z-index:2;display:flex;align-items:center;justify-content:center;width:40px;height:40px;border:1px solid var(--wp--preset--color--border,#DCE6DF);border-radius:50%;background:var(--wp--preset--color--surface,#F3F7F4);color:var(--wp--preset--color--dark,#10201A);margin-left:auto;cursor:pointer}\n .wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation__container{gap:0;width:100%}\n .wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation-item{width:100%}\n .wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation-item__content{display:block;width:100%;box-sizing:border-box;font-size:1.15rem;font-weight:700;padding:.8rem .4rem;color:var(--wp--preset--color--dark,#10201A);border-bottom:1px solid var(--wp--preset--color--border,#DCE6DF)}\n}\n\n@media(max-width:781px){\n .hb-trust-strip{padding:1rem .75rem!important}\n .hb-trust-strip .wp-block-columns{display:grid!important;grid-template-columns:1fr 1fr;gap:1rem .75rem}\n .hb-trust-strip .wp-block-column{margin:0!important;min-width:0}\n .hb-trust-icon{margin-bottom:.35rem}\n .hb-trust-icon img{width:40px;height:40px}\n .hb-trust-strip h3{font-size:.92rem!important;margin:.15rem 0;line-height:1.25}\n .hb-trust-strip p{font-size:.78rem!important;margin:0;line-height:1.35}\n}\nbody .hb-drawer-extras-source{display:none!important}\n.hb-drawer-head,.hb-drawer-foot{display:none!important}\n.wp-block-navigation__responsive-container.is-menu-open .hb-drawer-head{display:block!important}\n.wp-block-navigation__responsive-container.is-menu-open .hb-drawer-foot{display:block!important}\n.hb-drawer-head{margin:0 0 1rem;padding:0 3rem 1rem 0;border-bottom:1px solid var(--wp--preset--color--border,#DCE6DF);width:100%;box-sizing:border-box}\n.hb-drawer-brand{display:flex;align-items:center;gap:.6rem}\n.hb-drawer-logo{margin:0;line-height:0}\n.hb-drawer-logo img{width:42px;height:42px}\n.hb-drawer-title{font-size:1.15rem;font-weight:800;margin:0}\n.hb-drawer-title a{color:var(--wp--preset--color--dark,#10201A);text-decoration:none}\n.hb-drawer-login{margin-top:.9rem}\n.hb-drawer-login-btn{width:100%}\n.hb-drawer-login-btn .wp-block-button__link{display:flex;align-items:center;justify-content:center;gap:.5rem;width:100%;box-sizing:border-box;background:var(--wp--preset--color--primary,#0B6E4F);color:#fff;border-radius:999px;font-weight:800;padding:.7rem 1rem;text-decoration:none}\n.hb-drawer-foot{margin-top:1.4rem;border-top:1px solid var(--wp--preset--color--border,#DCE6DF);padding-top:1rem;width:100%;box-sizing:border-box}\n.hb-drawer-foot-title{margin:0 0 .5rem;font-size:.85rem;text-transform:uppercase;letter-spacing:.08em;color:var(--wp--preset--color--muted,#52635A)}\n.hb-drawer-contact{margin:0 0 .9rem;font-size:.92rem;line-height:1.7;color:var(--wp--preset--color--dark,#10201A)}\n.hb-drawer-contact a{color:var(--wp--preset--color--primary,#0B6E4F);font-weight:700;text-decoration:none}\n.hb-drawer-social{gap:.55rem;margin:0;padding:0}\n.hb-drawer-social .wp-social-link{width:40px;height:40px;border-radius:50%;background:var(--wp--preset--color--surface,#F3F7F4);border:1px solid var(--wp--preset--color--border,#DCE6DF);display:flex;align-items:center;justify-content:center}\n.hb-drawer-social .wp-social-link a{color:var(--wp--preset--color--primary,#0B6E4F);display:flex;align-items:center;justify-content:center;width:100%;height:100%}\n.hb-drawer-social svg{width:19px;height:19px}\n@media(min-width:782px){.hb-drawer-cats{display:none!important}body{padding-bottom:0!important}}\n.hb-header-wishlist{margin:0;line-height:1}\n.hb-header-wishlist a{position:relative;display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:50%;color:var(--wp--preset--color--dark,#10201A);text-decoration:none}\n.hb-header-wishlist a:hover{color:#E02424}\n.hb-wishlist-count{position:absolute;top:0;right:0;min-width:18px;height:18px;padding:0 4px;border-radius:999px;background:#E02424;color:#fff;font-size:.68rem;font-weight:800;align-items:center;justify-content:center;box-sizing:border-box}\n.hb-dock-wishlist-count{top:0;right:calc(50% - 26px);z-index:3}\n.hb-wishlist-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin:1rem 0 2rem}\n.hb-wishlist-card{position:relative;border:1px solid var(--wp--preset--color--border,#DCE6DF);border-radius:14px;background:#fff;padding:.9rem;display:flex;flex-direction:column;gap:.45rem;box-sizing:border-box}\n.hb-wishlist-thumb img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:10px;display:block}\n.hb-wishlist-name{font-size:.95rem;margin:0;line-height:1.35;padding-right:2.4rem;box-sizing:border-box}\n.hb-wishlist-name a{color:var(--wp--preset--color--dark,#10201A);text-decoration:none}\n.hb-wishlist-price{margin:0;font-weight:800;color:var(--wp--preset--color--primary,#0B6E4F)}\n.hb-wishlist-price del{color:#52635A;font-weight:600;margin-right:.3rem}\n.hb-wishlist-price ins{text-decoration:none}\n.hb-wishlist-actions{margin-top:auto}\n.hb-wishlist-cart{flex:1;display:inline-flex;align-items:center;justify-content:center;height:44px;background:var(--wp--preset--color--primary,#0B6E4F);color:#fff!important;border-radius:999px;font-weight:800;text-decoration:none!important;font-size:.88rem;white-space:nowrap;box-sizing:border-box}\n.hb-wishlist-remove{position:absolute;top:8px;right:8px;z-index:2;width:30px;height:30px;border-radius:50%;border:0;background:rgba(255,255,255,.94);box-shadow:0 3px 10px rgba(16,32,26,.18);color:#54626f;font-size:1.05rem;line-height:1;cursor:pointer}\n.hb-wishlist-empty{text-align:center;padding:2.5rem 1rem;border:1px dashed var(--wp--preset--color--border,#DCE6DF);border-radius:14px;margin:1rem 0 2rem;color:#52635A}\n.hb-wishlist-continue{display:inline-block;margin-top:.8rem;background:var(--wp--preset--color--primary,#0B6E4F);color:#fff!important;padding:.7rem 1.6rem;border-radius:999px;font-weight:800;text-decoration:none!important}\n@media(max-width:781px){.hb-wishlist-grid{grid-template-columns:1fr 1fr;gap:.7rem}.hb-wishlist-card{padding:.65rem}.hb-wishlist-name{font-size:.85rem}.hb-wishlist-cart{height:40px;font-size:.72rem}.hb-header-wishlist a{width:36px;height:36px}}';
	(document.head || document.documentElement).appendChild(style);
})();

/* HaatBazar front-end enhancements. Safe to re-run: every block guards
   against double-binding, so WooCommerce interactivity re-renders and
   fragment updates can re-initialise without duplicating UI. */
function haatbazarInit() {
/* HaatBazar: discount percentage badges + wishlist heart state (presentational only). */
(function () {
	'use strict';
	function num(text) {
		var n = parseFloat(String(text).replace(/[^0-9.]/g, ''));
		return isNaN(n) ? 0 : n;
	}
	document.querySelectorAll('.wc-block-product-template > li, .woocommerce ul.products li.product, .wc-block-grid__product').forEach(function (card) {
		var price = card.querySelector('.wc-block-components-product-price, .price');
		if (price) {
			var del = price.querySelector('del'), ins = price.querySelector('ins');
			if (del && ins && !card.querySelector('.hb-discount-badge')) {
				var regular = num(del.textContent), sale = num(ins.textContent);
				if (regular > sale && sale > 0) {
					var pct = Math.round((1 - sale / regular) * 100);
					var badge = document.createElement('span');
					badge.className = 'hb-discount-badge';
					badge.textContent = '-' + pct + '% OFF';
					card.classList.add('hb-has-discount');
					var sym = (ins.textContent.match(/[^0-9.,\s]+/) || [''])[0];
					var save = document.createElement('span');
					save.className = 'hb-save-text';
					save.textContent = ((window.haatbazarI18n && window.haatbazarI18n.save) || 'Save %s').replace('%s', sym + Math.round(regular - sale).toLocaleString());
					var row = document.createElement('div');
					row.className = 'hb-price-row';
					price.parentNode.insertBefore(row, price);
					row.appendChild(price);
					row.appendChild(save);
					card.appendChild(badge);
				}
			}
		}
	});
})();

/* HaatBazar: left-right carousels with prev/next arrows (brands, testimonials,
   categories, product sections, hero). Brands auto-scroll slowly. */
(function () {
	'use strict';
	var labels = (window.haatbazarI18n || {});
	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var tracks = [];
	document.querySelectorAll('.hb-carousel:not(.hb-hero-carousel)').forEach(function (el) { tracks.push(el); });
	document.querySelectorAll('.hb-products-carousel .wc-block-product-template').forEach(function (el) { tracks.push(el); });

	tracks.forEach(function (track) {
		if (track.dataset.hbCarousel) { return; }
		track.dataset.hbCarousel = '1';
		var section = track.closest('section') || track.parentElement;
		var head = section ? section.querySelector('.hb-section-head') : null;
		var nav = document.createElement('div');
		nav.className = 'hb-carousel-nav';
		var prev = document.createElement('button');
		prev.type = 'button'; prev.className = 'hb-carousel-btn hb-carousel-prev';
		prev.setAttribute('aria-label', labels.prev || 'Previous');
		prev.innerHTML = '&#8249;';
		var next = document.createElement('button');
		next.type = 'button'; next.className = 'hb-carousel-btn hb-carousel-next';
		next.setAttribute('aria-label', labels.next || 'Next');
		next.innerHTML = '&#8250;';
		nav.appendChild(prev); nav.appendChild(next);
		if (head) { head.appendChild(nav); } else { track.parentNode.insertBefore(nav, track); }

		function step() {
			var item = track.children[0];
			var w = item ? item.getBoundingClientRect().width + 16 : track.clientWidth * 0.8;
			return Math.max(w, track.clientWidth * 0.5);
		}
		function update() {
			var max = track.scrollWidth - track.clientWidth;
			nav.style.display = max > 8 ? '' : 'none';
			prev.disabled = track.scrollLeft <= 4;
			next.disabled = track.scrollLeft >= max - 4;
		}
		prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: reduced ? 'auto' : 'smooth' }); });
		next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: reduced ? 'auto' : 'smooth' }); });
		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();

		/* Drag to scroll (mouse); touch uses native swipe. */
		var down = false, startX = 0, startLeft = 0, moved = false;
		track.addEventListener('pointerdown', function (e) {
			if (e.pointerType !== 'mouse') { return; }
			down = true; moved = false; startX = e.clientX; startLeft = track.scrollLeft;
			track.classList.add('is-dragging');
		});
		window.addEventListener('pointermove', function (e) {
			if (!down) { return; }
			var dx = e.clientX - startX;
			if (Math.abs(dx) > 4) { moved = true; }
			track.scrollLeft = startLeft - dx;
		});
		window.addEventListener('pointerup', function () {
			if (!down) { return; }
			down = false; track.classList.remove('is-dragging');
			if (moved) {
				var block = function (ev) { ev.preventDefault(); ev.stopPropagation(); };
				track.addEventListener('click', block, { capture: true, once: true });
			}
		});

		/* Brands: slow auto-scroll, pause on hover/focus/touch, loop to start. */
		if (track.classList.contains('hb-carousel-brands') && !reduced) {
			var paused = false, timer = null;
			function tick() {
				if (paused || document.hidden) { return; }
				var max = track.scrollWidth - track.clientWidth;
				if (max <= 8) { return; }
				if (track.scrollLeft >= max - 4) { track.scrollTo({ left: 0, behavior: 'smooth' }); }
				else { track.scrollBy({ left: step(), behavior: 'smooth' }); }
			}
			timer = window.setInterval(tick, 3500);
			['mouseenter', 'focusin', 'touchstart'].forEach(function (ev) {
				track.addEventListener(ev, function () { paused = true; }, { passive: true });
			});
			['mouseleave', 'focusout'].forEach(function (ev) {
				track.addEventListener(ev, function () { paused = false; });
			});
			nav.addEventListener('mouseenter', function () { paused = true; });
			nav.addEventListener('mouseleave', function () { paused = false; });
		}
	});
})();

/* HaatBazar: shop search submits product search; search result count. */
(function () {
	'use strict';
	var count = document.querySelector('.hb-search-count');
	var results = document.querySelector('.hb-search-results');
	if (count) {
		var n = results ? results.querySelectorAll('.wc-block-product-template > li').length : 0;
		var tpl = (window.haatbazarI18n && window.haatbazarI18n.results) || 'Showing %d products';
		var one = (window.haatbazarI18n && window.haatbazarI18n.resultsOne) || 'Showing 1 product';
		count.textContent = n ? (1 === n ? one : tpl.replace('%d', n)) : '';
		if (!n) { var fb = document.querySelector('.hb-no-results-fallback'); if (fb) { fb.classList.add('is-visible'); } }
	}
})();

/* HaatBazar: All Categories dropdown toggle (click/tap/keyboard). */
(function () {
	'use strict';
	document.querySelectorAll('.hb-cat-dropdown').forEach(function (dd) {
		if (dd.dataset.hbBound) { return; }
		dd.dataset.hbBound = '1';
		var toggle = dd.querySelector('.hb-cat-toggle a');
		if (!toggle) { return; }
		toggle.setAttribute('aria-haspopup', 'true');
		toggle.setAttribute('aria-expanded', 'false');
		function setOpen(open) {
			dd.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		toggle.addEventListener('click', function (e) {
			e.preventDefault();
			setOpen(!dd.classList.contains('is-open'));
		});
		document.addEventListener('click', function (e) {
			if (!dd.contains(e.target)) { setOpen(false); }
		});
		dd.addEventListener('keydown', function (e) {
			if ('Escape' === e.key) { setOpen(false); toggle.focus(); }
		});
	});
})();

/* HaatBazar: review summary (average + rating bars) + avatar initials. */
(function () {
	'use strict';
	var reviews = document.querySelector('#reviews');
	if (!reviews || reviews.dataset.hbDone) { return; }
	reviews.dataset.hbDone = '1';
	var items = reviews.querySelectorAll('#comments ol.commentlist > li');
	var ratings = [];
	items.forEach(function (li) {
		var star = li.querySelector('.star-rating span');
		if (star) {
			var m = /width:\s*([\d.]+)%/.exec(star.getAttribute('style') || '');
			if (m) { ratings.push(Math.round(parseFloat(m[1]) / 20)); }
		}
		var author = li.querySelector('.woocommerce-review__author');
		var img = li.querySelector('img.avatar');
		if (author && img && author.textContent.trim()) {
			var initial = document.createElement('span');
			initial.className = 'hb-avatar-initial';
			initial.textContent = author.textContent.trim().charAt(0).toUpperCase();
			img.parentNode.insertBefore(initial, img);
			img.style.display = 'none';
		}
	});
	if (!ratings.length) { return; }
	var avg = ratings.reduce(function (a, b) { return a + b; }, 0) / ratings.length;
	var labels = window.haatbazarI18n || {};
	var summary = document.createElement('div');
	summary.className = 'hb-review-summary';
	var full = Math.round(avg);
	var stars = '★★★★★'.slice(0, full) + '☆☆☆☆☆'.slice(0, 5 - full);
	var bars = '';
	for (var s = 5; s >= 1; s--) {
		var c = ratings.filter(function (r) { return r === s; }).length;
		var pct = Math.round((c / ratings.length) * 100);
		bars += '<div class="hb-rating-bar"><span>' + s + ' ★</span><span class="hb-bar"><span style="width:' + pct + '%"></span></span><span>' + pct + '%</span></div>';
	}
	summary.innerHTML = '<div><div class="hb-avg">' + avg.toFixed(1) + '</div><div class="hb-avg-stars">' + stars + '</div><div class="hb-avg-count">' +
		(labels.reviewsCount || '%d reviews').replace('%d', ratings.length) + '</div></div><div class="hb-rating-bars">' + bars + '</div>';
	var comments = reviews.querySelector('#comments');
	if (comments) { comments.parentNode.insertBefore(summary, comments); }
})();

/* HaatBazar: shop sorting — force full navigation so ordering always applies
   (WooCommerce interactivity router region may not refresh the collection). */
(function () {
	'use strict';
	document.querySelectorAll('form.woocommerce-ordering select.orderby, .wc-block-catalog-sorting select').forEach(function (select) {
		if (select.dataset.hbBound) { return; }
		select.dataset.hbBound = '1';
		select.addEventListener('change', function (e) {
			e.stopPropagation();
			var url = new URL(window.location.href);
			url.searchParams.set('orderby', select.value);
			url.searchParams.delete('paged');
			window.location.href = url.toString();
		}, true);
	});
})();

/* HaatBazar: flash-sale countdown to local end of day (or data-target). */
(function () {
	'use strict';
	document.querySelectorAll('.hb-countdown').forEach(function (box) {
		if (box.dataset.hbBound) { return; }
		box.dataset.hbBound = '1';
		var nums = box.querySelectorAll('.hb-count strong');
		if (nums.length < 3) { return; }
		function target() {
			var t = box.getAttribute('data-target');
			if (t) {
				var d = new Date(t);
				if (!isNaN(d) && d > new Date()) { return d; }
			}
			var end = new Date();
			end.setHours(23, 59, 59, 999);
			return end;
		}
		var end = target();
		function pad(n) { return (n < 10 ? '0' : '') + n; }
		function tick() {
			var diff = Math.max(0, end - new Date());
			var h = Math.floor(diff / 3600000);
			var m = Math.floor((diff % 3600000) / 60000);
			var s = Math.floor((diff % 60000) / 1000);
			nums[0].textContent = pad(h);
			nums[1].textContent = pad(m);
			nums[2].textContent = pad(s);
		}
		tick();
		window.setInterval(tick, 1000);
	});
})();

/* HaatBazar: hero slider arrows + dots. */
(function () {
	'use strict';
	var labels = window.haatbazarI18n || {};
	document.querySelectorAll('.hb-hero-wrap').forEach(function (wrap) {
		if (wrap.dataset.hbBound) { return; }
		wrap.dataset.hbBound = '1';
		var track = wrap.querySelector('.hb-hero-carousel');
		if (!track) { return; }
		var prev = document.createElement('button');
		prev.type = 'button'; prev.className = 'hb-hero-arrow hb-hero-prev';
		prev.setAttribute('aria-label', labels.prev || 'Previous'); prev.innerHTML = '&#8249;';
		var next = document.createElement('button');
		next.type = 'button'; next.className = 'hb-hero-arrow hb-hero-next';
		next.setAttribute('aria-label', labels.next || 'Next'); next.innerHTML = '&#8250;';
		wrap.appendChild(prev); wrap.appendChild(next);
		prev.addEventListener('click', function () { track.scrollBy({ left: -track.clientWidth, behavior: 'smooth' }); });
		next.addEventListener('click', function () { track.scrollBy({ left: track.clientWidth, behavior: 'smooth' }); });
		var dots = wrap.querySelector('.hb-hero-dots');
		if (dots) {
			var count = track.children.length;
			dots.innerHTML = '';
			for (var i = 0; i < count; i++) {
				var d = document.createElement('span');
				d.textContent = '●';
				if (0 === i) { d.className = 'hb-dot-active'; }
				dots.appendChild(d);
				dots.appendChild(document.createTextNode(' '));
			}
			track.addEventListener('scroll', function () {
				var idx = Math.round(track.scrollLeft / track.clientWidth);
				dots.querySelectorAll('span').forEach(function (d, j) {
					d.classList.toggle('hb-dot-active', j === idx);
				});
			}, { passive: true });
		}
	});
})();

/* HaatBazar: blog read time + share links. */
(function () {
	'use strict';
	document.querySelectorAll('.hb-post-card, .hb-featured-post').forEach(function (card) {
		var slot = card.querySelector('.hb-read-time');
		var excerpt = card.querySelector('.wp-block-post-excerpt');
		if (slot && excerpt) {
			var words = excerpt.textContent.trim().split(/\s+/).length;
			var mins = Math.max(1, Math.round(words / 40));
			slot.textContent = mins + ' min read';
		}
	});
	var single = document.querySelector('.hb-post-content');
	if (single) {
		var slot2 = document.querySelector('.hb-post-meta .hb-read-time');
		if (slot2) {
			var w = single.textContent.trim().split(/\s+/).length;
			slot2.textContent = Math.max(1, Math.round(w / 200)) + ' min read';
		}
		var url = encodeURIComponent(window.location.href);
		var title = encodeURIComponent(document.title);
		var fb = document.querySelector('.hb-share-fb');
		var x = document.querySelector('.hb-share-x');
		var wa = document.querySelector('.hb-share-wa');
		if (fb) { fb.href = 'https://www.facebook.com/sharer/sharer.php?u=' + url; }
		if (x) { x.href = 'https://twitter.com/intent/tweet?url=' + url + '&text=' + title; }
		if (wa) { wa.href = 'https://wa.me/?text=' + title + '%20' + url; }
	}
})();

/* HaatBazar: mobile Menu button label + categories inside the drawer. */
(function () {
	'use strict';
	var labels = window.haatbazarI18n || {};
	document.querySelectorAll('.hb-pages-nav .wp-block-navigation__responsive-container-open').forEach(function (btn) {
		if (!btn.querySelector('.hb-menu-label')) {
			var span = document.createElement('span');
			span.className = 'hb-menu-label';
			span.textContent = labels.menu || 'Menu';
			btn.appendChild(span);
		}
		var nav = btn.closest('.hb-pages-nav');
		var container = nav ? nav.querySelector('.wp-block-navigation__responsive-container') : null;
		var panel = document.querySelector('.hb-cat-panel');
		if (container && panel && !container.querySelector('.hb-drawer-cats')) {
			var wrap = document.createElement('div');
			wrap.className = 'hb-drawer-cats';
			var h = document.createElement('h3');
			h.textContent = labels.categories || 'Categories';
			wrap.appendChild(h);
			panel.querySelectorAll('.hb-cat-row').forEach(function (row) { wrap.appendChild(row.cloneNode(true)); });
			var dialog = container.querySelector('.wp-block-navigation__responsive-dialog') || container;
			dialog.appendChild(wrap);
		}
		/* Drawer head (logo + login) and foot (contact + social), cloned
		   from the editable hidden source in the category-nav pattern. */
		var container2 = nav ? nav.querySelector('.wp-block-navigation__responsive-container') : null;
		var source = document.querySelector('.hb-drawer-extras-source');
		if (source) { source.hidden = true; source.setAttribute('aria-hidden', 'true'); source.style.setProperty('display', 'none', 'important'); }
		if (container2 && source && !container2.querySelector('.hb-drawer-head')) {
			var dialog2 = container2.querySelector('.wp-block-navigation__responsive-dialog') || container2;
			var head = source.querySelector('.hb-drawer-head');
			var foot = source.querySelector('.hb-drawer-foot');
			var list = dialog2.querySelector('.wp-block-navigation__container');
			if (head) {
				var headClone = head.cloneNode(true);
				headClone.removeAttribute('hidden'); headClone.removeAttribute('aria-hidden'); headClone.style.removeProperty('display');
				if (list && list.parentNode) { list.parentNode.insertBefore(headClone, list); } else { dialog2.insertBefore(headClone, dialog2.firstChild); }
			}
			if (foot) {
				var footClone = foot.cloneNode(true);
				footClone.removeAttribute('hidden'); footClone.removeAttribute('aria-hidden'); footClone.style.removeProperty('display');
				dialog2.appendChild(footClone);
			}
		}
	});
	/* Bottom dock "Menu" opens the SAME drawer as the top Menu button
	   (logo + login + pages + categories + contact + socials). The dock
	   links keep /shop/ as a no-JS fallback. */
	document.querySelectorAll('.hb-dock-menu a').forEach(function (link) {
		if (link.dataset.hbDrawerBound) { return; }
		link.dataset.hbDrawerBound = '1';
		link.setAttribute('aria-haspopup', 'true');
		link.addEventListener('click', function (e) {
			var opener = document.querySelector('.hb-pages-nav .wp-block-navigation__responsive-container-open');
			if (opener) {
				e.preventDefault();
				opener.click();
			}
		});
	});
})();

/* HaatBazar: wishlist heart as centred SVG icon. */
(function () {
	'use strict';
	document.querySelectorAll('.hb-wishlist-btn a').forEach(function (a) {
		if (a.querySelector('svg')) { return; }
		a.innerHTML = '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M12 20.7C6.4 16.9 3 13.6 3 9.9 3 7.2 5 5 7.6 5c1.7 0 3.4.9 4.4 2.4C13 5.9 14.7 5 16.4 5 19 5 21 7.2 21 9.9c0 3.7-3.4 7-9 10.8z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>';
	});
})();

/* HaatBazar: Buy Now button beside Add to cart (cards + single product).
   Links to /checkout/?add-to-cart=<id> — WooCommerce handles the rest. */
(function () {
	'use strict';
	var label = (window.haatbazarI18n && window.haatbazarI18n.buyNow) || 'Buy Now';
	function buyLink(id) {
		var a = document.createElement('a');
		a.className = 'hb-buy-now';
		a.href = '/checkout/?add-to-cart=' + id;
		a.textContent = label;
		return a;
	}
	var cartLabel = (window.haatbazarI18n && window.haatbazarI18n.cart) || 'Cart';
	document.querySelectorAll('.wc-block-product-template > li, .woocommerce ul.products li.product').forEach(function (card) {
		/* Short card label: "Add to cart" -> "Cart" (single product keeps full label). */
		var addBtn = card.querySelector('.wc-block-components-product-button__button, a.button.add_to_cart_button, a.add_to_cart_button');
		if (addBtn && !card.classList.contains('product-type-variable')) {
			addBtn.childNodes.forEach(function (n) {
				if (n.nodeType === 3 && n.textContent.trim()) { n.textContent = cartLabel; }
			});
			var span = addBtn.querySelector('span');
			if (span && span.textContent.trim() && !span.querySelector('svg')) { span.textContent = cartLabel; }
		}
		if (card.querySelector('.hb-buy-now')) { return; }
		var m = /(?:^|\s)post-(\d+)(?:\s|$)/.exec(card.className);
		var btnWrap = card.querySelector('.wc-block-components-product-button');
		var btn = btnWrap || card.querySelector('a.button.add_to_cart_button, a.add_to_cart_button');
		if (!m || !btn) { return; }
		var row = document.createElement('div');
		row.className = 'hb-card-actions';
		btn.parentNode.insertBefore(row, btn);
		row.appendChild(btn);
		var link = buyLink(m[1]);
		if (card.classList.contains('product-type-variable')) {
			var titleLink = card.querySelector('.wp-block-post-title a, .woocommerce-loop-product__title');
			if (titleLink) { link.href = titleLink.href; }
		}
		row.appendChild(link);
	});
	var form = document.querySelector('form.cart');
	if (form && !form.querySelector('.hb-buy-now')) {
		var addBtn = form.querySelector('button.single_add_to_cart_button, button[name="add-to-cart"]');
		var idField = form.querySelector('input[name="product_id"], input[name="add-to-cart"]');
		var id = (addBtn && addBtn.value) || (idField && idField.value) || null;
		if (addBtn && id) {
			var link = buyLink(id);
			link.addEventListener('click', function () {
				var qty = form.querySelector('input.qty');
				if (qty && parseInt(qty.value, 10) > 1) {
					link.href = '/checkout/?add-to-cart=' + id + '&quantity=' + parseInt(qty.value, 10);
				}
			});
			addBtn.parentNode.insertBefore(link, addBtn.nextSibling);
		}
	}
})();

/* HaatBazar: variation selectors as pill/swatch buttons synced to Woo selects. */
(function () {
	'use strict';
	var form = document.querySelector('form.variations_form');
	if (!form) { return; }
	var colors = { black:'#111', white:'#fff', red:'#E02424', green:'#0B6E4F', blue:'#2563EB', navy:'#1E3A5F', maroon:'#7B1E2B', brown:'#7A4A21', pink:'#EC4899', yellow:'#F5A300', orange:'#F97316', grey:'#9AA7B1', gray:'#9AA7B1', purple:'#7C3AED' };
	form.querySelectorAll('.variations select').forEach(function (select) {
		if (select.dataset.hbPills) { return; }
		select.dataset.hbPills = '1';
		var wrap = document.createElement('div');
		wrap.className = 'hb-variation-pills';
		Array.prototype.forEach.call(select.options, function (opt) {
			if (!opt.value) { return; }
			var btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'hb-variation-pill';
			btn.dataset.value = opt.value;
			var key = opt.textContent.trim().toLowerCase();
			if (colors[key]) {
				var sw = document.createElement('span');
				sw.className = 'hb-swatch';
				sw.style.background = colors[key];
				btn.appendChild(sw);
			}
			btn.appendChild(document.createTextNode(opt.textContent.trim()));
			btn.addEventListener('click', function () {
				select.value = (select.value === opt.value) ? '' : opt.value;
				select.dispatchEvent(new Event('change', { bubbles: true }));
				if (window.jQuery) { window.jQuery(select).trigger('change'); }
				sync();
			});
			wrap.appendChild(btn);
		});
		select.parentNode.insertBefore(wrap, select);
		select.style.display = 'none';
		select.addEventListener('change', sync);
		function sync() {
			wrap.querySelectorAll('.hb-variation-pill').forEach(function (btn) {
				btn.classList.toggle('is-selected', btn.dataset.value === select.value);
				var opt = select.querySelector('option[value="' + btn.dataset.value + '"]');
				btn.disabled = !!(opt && opt.disabled);
			});
		}
		sync();
	});
	/* Buy Now follows chosen variation + quantity; disabled until chosen. */
	var buy = form.querySelector('.hb-buy-now');
	var variationInput = form.querySelector('input.variation_id');
	function syncBuy() {
		if (!buy) { return; }
		var vid = variationInput ? parseInt(variationInput.value, 10) : 0;
		buy.classList.toggle('is-disabled', !vid);
		buy.setAttribute('aria-disabled', vid ? 'false' : 'true');
		if (vid) { buy.href = '/checkout/?add-to-cart=' + vid; }
	}
	if (buy && !buy.dataset.hbVarBound) {
		buy.dataset.hbVarBound = '1';
		buy.addEventListener('click', function (e) {
			var vid = variationInput ? parseInt(variationInput.value, 10) : 0;
			if (!vid) { e.preventDefault(); return; }
			var qty = form.querySelector('input.qty');
			var q = qty ? parseInt(qty.value, 10) : 1;
			buy.href = '/checkout/?add-to-cart=' + vid + (q > 1 ? '&quantity=' + q : '');
		});
		syncBuy();
		if (window.jQuery) { window.jQuery(form).on('found_variation reset_data hide_variation', function () { setTimeout(syncBuy, 50); }); }
		form.addEventListener('change', function () { setTimeout(syncBuy, 50); });
	}
})();

/* HaatBazar: wishlist (presentational, browser-local).
   Hearts toggle product IDs in localStorage; the header/dock badge
   shows the count; the /wishlist/ page renders the saved products via
   the WooCommerce Store API. No account or server storage involved. */
(function () {
	'use strict';
	var labels = (window.haatbazarI18n || {});
	var KEY = 'hb-wishlist-ids';
	function readIds() {
		try {
			var raw = JSON.parse(localStorage.getItem(KEY) || '[]');
			return Array.isArray(raw) ? raw.filter(function (n) { return parseInt(n, 10) > 0; }).map(function (n) { return parseInt(n, 10); }) : [];
		} catch (e) { return []; }
	}
	function writeIds(ids) {
		try { localStorage.setItem(KEY, JSON.stringify(ids)); } catch (e) { /* storage unavailable */ }
		updateBadges(ids);
	}
	function updateBadges(ids) {
		ids = ids || readIds();
		document.querySelectorAll('.hb-wishlist-count').forEach(function (badge) {
			badge.textContent = ids.length;
			badge.style.display = ids.length ? 'flex' : 'none';
		});
	}
	/* Dock Wishlist badge (header badge is in the header pattern). */
	document.querySelectorAll('.hb-dock-item a[href$="/wishlist/"]').forEach(function (a) {
		var item = a.closest('.hb-dock-item');
		if (!item || item.querySelector('.hb-wishlist-count')) { return; }
		item.style.position = 'relative';
		var badge = document.createElement('span');
		badge.className = 'hb-wishlist-count hb-dock-wishlist-count';
		badge.style.display = 'none';
		item.appendChild(badge);
	});
	/* Card hearts: toggle saved state. */
	document.querySelectorAll('.wc-block-product-template > li, .woocommerce ul.products li.product, .wc-block-grid__product').forEach(function (card) {
		var heart = card.querySelector('.hb-wishlist-btn a');
		if (!heart) { return; }
		var m = /(?:^|\s)post-(\d+)(?:\s|$)/.exec(card.className);
		if (!m) { return; }
		var id = parseInt(m[1], 10);
		/* Migrate the old title-keyed saves. */
		try {
			var title = card.querySelector('.wp-block-post-title a, .woocommerce-loop-product__title');
			var oldKey = 'hb-wishlist:' + (title ? title.textContent.trim() : heart.href);
			if (localStorage.getItem(oldKey)) {
				var ids = readIds();
				if (ids.indexOf(id) === -1) { ids.push(id); writeIds(ids); }
				localStorage.removeItem(oldKey);
			}
		} catch (e) { /* storage unavailable */ }
		heart.classList.toggle('is-active', readIds().indexOf(id) !== -1);
		heart.setAttribute('aria-pressed', heart.classList.contains('is-active') ? 'true' : 'false');
		if (!heart.dataset.hbBound) {
			heart.dataset.hbBound = '1';
			heart.addEventListener('click', function (e) {
				e.preventDefault();
				var ids = readIds();
				var at = ids.indexOf(id);
				if (at === -1) { ids.push(id); } else { ids.splice(at, 1); }
				writeIds(ids);
				heart.classList.toggle('is-active', at === -1);
				heart.setAttribute('aria-pressed', at === -1 ? 'true' : 'false');
			});
		}
	});
	updateBadges();

	/* Wishlist page: render saved products. */
	var isWishlistPage = /\/wishlist\/?$/.test(window.location.pathname) || document.body.classList.contains('page-wishlist');
	if (!isWishlistPage || document.querySelector('.hb-wishlist-page')) { return; }
	var host = document.querySelector('.entry-content') || document.querySelector('main .wp-block-post-content') || document.querySelector('main');
	if (!host) { return; }
	var wrap = document.createElement('div');
	wrap.className = 'hb-wishlist-page';
	if ('MAIN' === host.tagName) { host.appendChild(wrap); } else { host.insertBefore(wrap, host.firstChild); }

	function esc(s) {
		return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}
	function money(prices, value) {
		var minor = (prices && prices.currency_minor_unit) || 0;
		var amount = (parseInt(value, 10) || 0) / Math.pow(10, minor);
		var symbol = (prices && prices.currency_symbol) || '';
		var text = amount.toLocaleString(undefined, { minimumFractionDigits: minor, maximumFractionDigits: minor });
		return (prices && prices.currency_prefix) ? prices.currency_prefix + text : symbol + text;
	}
	function emptyState() {
		wrap.innerHTML = '<div class="hb-wishlist-empty"><p>' + esc(labels.wishlistEmpty || 'Your wishlist is empty. Tap the heart on any product to save it here.') + '</p>' +
			'<a class="hb-wishlist-continue" href="/shop/">' + esc(labels.continueShopping || 'Continue shopping') + '</a></div>';
	}
	function render(products) {
		if (!products.length) { emptyState(); return; }
		var html = '<div class="hb-wishlist-grid">';
		products.forEach(function (p) {
			var img = (p.images && p.images[0]) ? p.images[0].src : '';
			var prices = p.prices || {};
			var priceHtml = '';
			if (prices.sale_price && prices.regular_price && prices.sale_price !== prices.regular_price) {
				priceHtml = '<del>' + esc(money(prices, prices.regular_price)) + '</del> <ins>' + esc(money(prices, prices.sale_price)) + '</ins>';
			} else if (prices.price) {
				priceHtml = esc(money(prices, prices.price));
			}
			var variable = ('variable' === p.type);
			var cartHref = variable ? p.permalink : '/?add-to-cart=' + p.id;
			var buyHref = variable ? p.permalink : '/checkout/?add-to-cart=' + p.id;
			html += '<article class="hb-wishlist-card" data-id="' + p.id + '">' +
				'<button type="button" class="hb-wishlist-remove" data-remove="' + p.id + '" aria-label="' + esc(labels.remove || 'Remove') + '">&times;</button>' +
				(img ? '<a class="hb-wishlist-thumb" href="' + esc(p.permalink) + '"><img src="' + esc(img) + '" alt="' + esc(p.name) + '" loading="lazy"></a>' : '') +
				'<h3 class="hb-wishlist-name"><a href="' + esc(p.permalink) + '">' + esc(p.name) + '</a></h3>' +
				(priceHtml ? '<p class="hb-wishlist-price">' + priceHtml + '</p>' : '') +
				'<div class="hb-card-actions hb-wishlist-actions">' +
				'<a class="hb-wishlist-cart" href="' + esc(cartHref) + '">' + esc(variable ? (labels.selectOptions || 'Select options') : (labels.cart || 'Cart')) + '</a>' +
				'<a class="hb-buy-now" href="' + esc(buyHref) + '">' + esc(labels.buyNow || 'Buy Now') + '</a>' +
				'</div></article>';
		});
		html += '</div>';
		wrap.innerHTML = html;
		wrap.querySelectorAll('[data-remove]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var id = parseInt(btn.getAttribute('data-remove'), 10);
				writeIds(readIds().filter(function (n) { return n !== id; }));
				var card = btn.closest('.hb-wishlist-card');
				if (card) { card.remove(); }
				if (!wrap.querySelector('.hb-wishlist-card')) { emptyState(); }
			});
		});
	}
	var ids = readIds();
	if (!ids.length) { emptyState(); return; }
	wrap.innerHTML = '<p class="hb-wishlist-loading">' + esc(labels.loading || 'Loading…') + '</p>';
	fetch('/wp-json/wc/store/v1/products?include=' + ids.join(',') + '&per_page=100', { credentials: 'same-origin' })
		.then(function (r) { return r.ok ? r.json() : []; })
		.then(function (products) {
			/* Keep saved order; drop IDs that no longer exist. */
			var byId = {};
			(products || []).forEach(function (p) { byId[p.id] = p; });
			var ordered = ids.filter(function (id) { return byId[id]; }).map(function (id) { return byId[id]; });
			if (ordered.length !== ids.length) { writeIds(ordered.map(function (p) { return p.id; })); }
			render(ordered);
		})
		.catch(function () { emptyState(); });
})();

}

/* Boot on DOMContentLoaded (or immediately if already parsed), then watch
   for WooCommerce interactivity / fragment re-renders and re-initialise.
   The observer is disconnected while init runs so our own DOM changes
   do not retrigger it. */
(function () {
	'use strict';
	var observer = null;
	var timer = null;
	function run() {
		if (observer) { observer.disconnect(); }
		try { haatbazarInit(); } catch (e) { /* never break the shop */ }
		if (observer && document.body) {
			observer.observe(document.body, { childList: true, subtree: true });
		}
	}
	function schedule() {
		window.clearTimeout(timer);
		timer = window.setTimeout(run, 150);
	}
	if ('MutationObserver' in window) {
		observer = new MutationObserver(schedule);
	}
	if ('loading' === document.readyState) {
		document.addEventListener('DOMContentLoaded', run);
	} else {
		run();
	}
	/* WooCommerce fragment refreshes (cart drawer, add-to-cart AJAX). */
	if (window.jQuery) {
		window.jQuery(document.body).on(
			'updated_fragments wc_fragments_loaded added_to_cart removed_from_cart',
			schedule
		);
	}
})();
