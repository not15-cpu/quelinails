<aside class="sidebar">
    <div class="sidebar-header">
        <button class="close-sidebar" aria-label="Close Menu">
            <i class="fas fa-times"></i>
        </button>
        <a href="<?=URL_BASE;?>dashboard" class="sidebar-logo">
            <i class="fas fa-spa"></i> <?=SITE_NAME;?>
        </a>
        <small style="color: var(--muted-text);">Portal do Cliente</small>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="<?=URL_BASE;?>dashboard" class="<?= $currentPage === 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?=URL_BASE;?>agendamentos" class="<?= $currentPage === 'agendamentos' ? 'active' : ''; ?>">
                <i class="fas fa-calendar"></i> Meus Agendamentos
            </a>
        </li>
        <?php if (isset($clienteInfo['role']) && $clienteInfo['role'] === 'Admin'): ?>
            <li>
                <a href="#" class="admin-menu <?= in_array($currentPage, ['clientes', 'servicos', 'funcionarios', 'admin-agendamentos']) ? 'active' : ''; ?>" id="showDropMenu">
                    <i class="fas fa-user-shield"></i> Administrador
                    <i class="fas fa-chevron-down"></i>
                </a>
                <ul class="admin-submenu <?= in_array($currentPage, ['clientes', 'servicos', 'funcionarios', 'admin-agendamentos']) ? 'active' : ''; ?>">
                    <li>
                        <a href="<?=URL_BASE;?>clientes/listar" class="<?= $currentPage === 'clientes' ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i> Clientes
                        </a>
                    </li>
                    <li>
                        <a href="<?=URL_BASE;?>services/listar" class="<?= $currentPage === 'servicos' ? 'active' : ''; ?>">
                            <i class="fas fa-briefcase"></i> Serviços
                        </a>
                    </li>
                    <li>
                        <a href="<?=URL_BASE;?>funcionario" class="<?= $currentPage === 'funcionarios' ? 'active' : ''; ?>">
                            <i class="fas fa-user-tie"></i> Funcionários
                        </a>
                    </li>
                    <li>
                        <a href="<?=URL_BASE;?>admin/agendamentos" class="<?= $currentPage === 'admin-agendamentos' ? 'active' : ''; ?>">
                            <i class="fas fa-calendar-check"></i> Agendamentos
                        </a>
                    </li>
                    <li>
                        <a href="<?=URL_BASE;?>admin/confirmados" class="<?= $currentPage === 'admin-agendamentos' ? 'active' : ''; ?>">
                            <i class="fas fa-check-circle"></i> Confirmados
                        </a>
                    </li>
                </ul>
            </li>
        <?php endif; ?>
        <li>
            <a href="<?=URL_BASE;?>auth/logout" class="logout">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </li>
    </ul>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const closeBtn = document.querySelector('.close-sidebar');
    const showDropMenu = document.getElementById('showDropMenu');
    const adminSubmenu = document.querySelector('.admin-submenu');
    const chevronIcon = showDropMenu?.querySelector('.fa-chevron-down');

    // Toggle admin menu
    if (showDropMenu) {
        showDropMenu.addEventListener('click', function(e) {
            e.preventDefault();
            this.classList.toggle('active');
            adminSubmenu.classList.toggle('active');
            chevronIcon.style.transform = adminSubmenu.classList.contains('active') ? 'rotate(180deg)' : 'rotate(0)';
        });
    }

    // Close sidebar when clicking outside
    document.addEventListener('click', function(e) {
        if (!sidebar.contains(e.target) && !e.target.closest('.hamburger-menu')) {
            sidebar.classList.remove('active');
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 1024) {
            sidebar.classList.remove('active');
        }
    });
});
</script>
