{{-- Hiasan khusus halaman pembeli, admin tidak terpengaruh --}}
<style>
    body {
        background-image: radial-gradient(rgba(236,72,153,.13) 2px, transparent 2.5px), radial-gradient(rgba(251,191,36,.18) 2px, transparent 2.5px);
        background-size: 34px 34px;
        background-position: 0 0, 17px 17px;
    }
    .card { transition: transform .2s, box-shadow .2s; }
    .product:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -8px rgba(236,72,153,.35); }
    .product.picked { border-color: #ec4899; background: #fdf2f8; }
    .btn, .btn-light, .chip { transition: transform .1s; }
    .btn:active, .btn-light:active, .chip:active { transform: scale(.94); }
    .float { animation: float 4s ease-in-out infinite; }
    .pop { animation: pop .35s ease; }
    .ribbon { display: flex; width: max-content; animation: slide 25s linear infinite; }
    .reveal { animation: rise .5s ease both; }
    @keyframes float { 50% { transform: translateY(-10px) rotate(6deg); } }
    @keyframes pop { 50% { transform: scale(1.3); } }
    @keyframes slide { to { transform: translateX(-50%); } }
    @keyframes rise { from { opacity: 0; transform: translateY(14px); } }
    @media (prefers-reduced-motion: reduce) { .float, .pop, .ribbon, .reveal { animation: none; } }
</style>
