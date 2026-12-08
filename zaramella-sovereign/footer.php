<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand">
					<span class="dot"></span>
					<?php bloginfo( 'name' ); ?>
				</a>
				<p><?php echo esc_html( get_theme_mod( 'zs_footer_desc', 'Consulenza IT e sviluppo software su misura con intelligenza artificiale. Il codice è tuo. Nessun costo di mantenimento.' ) ); ?></p>
			</div>

			<div class="footer-col">
				<h5>Navigazione</h5>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#workflow' ) ); ?>">Workflow</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#consulenza' ) ); ?>">Consulenza</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#software' ) ); ?>">Software</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#sovranita' ) ); ?>">Sovranità</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#contatto' ) ); ?>">Contatto</a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h5>Prodotti</h5>
				<ul>
					<?php foreach ( zs_products() as $zs_product ) : // Elenco unico in functions.php (zs_products). ?>
						<li><a href="<?php echo esc_url( home_url( $zs_product['url'] ) ); ?>"><?php echo esc_html( $zs_product['name'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="footer-col">
				<h5>System Status</h5>
				<div class="status-row"><span>Server Time</span><span class="v mono" id="zs-clock">--:--:--</span></div>
				<div class="status-row"><span>Uptime</span><span class="v mono" id="zs-uptime">0s</span></div>
				<div class="status-row"><span>State</span><span class="v ok mono">Operational</span></div>
			</div>
		</div>

		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> ZARAMELLA CONSULTING SRL — P.IVA 05696830289</span>
			<span>
				<a href="<?php echo esc_url( home_url( '/#sovranita' ) ); ?>">Code Sovereignty Manifesto</a> · <a href="<?php echo esc_url( home_url( '/#contatto' ) ); ?>">Contatto</a>
				<?php
				$zs_privacy_page = get_page_by_path( 'consulting/informativa-privacy' );
				if ( $zs_privacy_page ) :
					?>
					· <a href="<?php echo esc_url( get_permalink( $zs_privacy_page ) ); ?>">Informativa Privacy</a>
				<?php endif; ?>
			</span>
		</div>

		<?php if ( is_front_page() ) : ?>
		<div class="footer-service">
			<a href="<?php echo esc_url( home_url( '/znotekeeper/' ) ); ?>" rel="nofollow"><svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="1"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>Accedi a ZNoteKeeper</a>
		</div>
		<style>.footer-service{display:flex;justify-content:center;padding:0 0 22px}.footer-service a{display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border:1px solid var(--border,#1e2939);font-family:var(--font-mono,monospace);font-size:.68rem;letter-spacing:.08em;text-transform:uppercase;color:#5c6b82;text-decoration:none;transition:color .2s,border-color .2s}.footer-service a:hover,.footer-service a:focus-visible{color:var(--accent,#ffd500);border-color:var(--accent,#ffd500)}</style>
		<?php endif; ?>
	</div>
</footer>

<?php zs_mobile_bar(); // Barra mobile in fondo pagina (functions.php), aggiunta l'08/12/2026 19:45. ?>

<a href="#" class="whatsapp-fab" data-wa="<?php echo esc_attr( zs_whatsapp_url_encoded() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Scrivici su WhatsApp">
	<?php zs_whatsapp_icon( 30 ); ?>
</a>

<?php wp_footer(); ?>
</body>
</html>
