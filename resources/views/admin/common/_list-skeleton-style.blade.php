.list-skeleton { display:block; height:12px; border-radius:6px; background:#eee8f5; animation:list-skeleton-pulse 1.2s ease-in-out infinite alternate; }
.list-skeleton-icon { width:38px; height:38px; flex:none; border-radius:8px; }
@keyframes list-skeleton-pulse { to { opacity:.45; } }
@media (prefers-reduced-motion: reduce) { .list-skeleton { animation:none; } }
