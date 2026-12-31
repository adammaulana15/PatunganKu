<button type="button" class="btn btn-outline-secondary side-toggle" id="side-toggle" aria-label="Perkecil atau perbesar panel" title="Perkecil atau perbesar panel"><i data-lucide="panel-left"></i></button>
<script>
(() => {
    const root = document.documentElement;
    try { root.classList.toggle('side-mini', localStorage.getItem('side-mini') === '1'); } catch (e) {}
    document.getElementById('side-toggle').addEventListener('click', () => {
        const mini = root.classList.toggle('side-mini');
        try { localStorage.setItem('side-mini', mini ? '1' : '0'); } catch (e) {}
    });
})();
</script>
