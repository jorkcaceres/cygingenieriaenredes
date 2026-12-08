/* C&G Redes: sombra del encabezado al hacer scroll. */
(function () {
	var header = document.querySelector('.cg-header');
	if (!header) return;
	var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
	onScroll();
	window.addEventListener('scroll', onScroll, { passive: true });
})();
