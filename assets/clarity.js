/* Microsoft Clarity. A separate file so pages with "script-src 'self'" can run it. */
(function(c,l,a,r,i,t,y){
    // Record bundles.thebrix.io only: not other subdomains, local copies or test sites.
    if (c.location.hostname !== 'bundles.thebrix.io') return;
    c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
    t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
    y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
})(window, document, "clarity", "script", "101k6h2d6dg");
