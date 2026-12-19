</main>
</div>
</div>

<!-- Footer utama aplikasi -->
<footer class="border-t border-slate-200/80 bg-white">
  <div class="px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
    <span>&copy; <?= date('Y'); ?> StockCluster &mdash; Sistem Clustering Saham</span>
    <span>PER &bull; PBV &bull; Sektor</span>
  </div>
</footer>

<script>
  // Kontrol buka/tutup drawer sidebar di layar mobile
  const mobileSidebarBtn = document.getElementById('mobileSidebarBtn');
  const closeSidebarBtn = document.getElementById('closeSidebarBtn');
  const mainSidebar = document.getElementById('mainSidebar');
  const sidebarBackdrop = document.getElementById('sidebarBackdrop');

  function openSidebar() {
    mainSidebar?.classList.remove('-translate-x-full');
    sidebarBackdrop?.classList.remove('hidden');
  }

  function closeSidebar() {
    mainSidebar?.classList.add('-translate-x-full');
    sidebarBackdrop?.classList.add('hidden');
  }

  mobileSidebarBtn?.addEventListener('click', openSidebar);
  closeSidebarBtn?.addEventListener('click', closeSidebar);
  sidebarBackdrop?.addEventListener('click', closeSidebar);
</script>

</body>

</html>