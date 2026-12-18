<div>
    <ul class="nav-main">
        <li class="nav-main-heading" style="margin-top: -20px;font-size: 10px">Dashboard</li>
        <li class="nav-main-item mt-2">
            <a class="nav-main-link {{Request::is('/') ? 'active' : ''}}" href="/">
                <i class="nav-main-link-icon fa fa-home ml-1"></i>
                <span class="nav-main-link-name ml-1">Halaman Utama</span>
            </a>
        </li>
        <li class="nav-main-heading" style="font-size: 10px;">Menu</li>
        <li class="nav-main-item mt-2">
            <a class="nav-main-link {{Request::is('main/menu/*') ? 'active' : ''}}" href="/main/menu/data">
                <i class="nav-main-link-icon fa fa-box ml-1"></i>
                <span class="nav-main-link-name ml-1">Data Barang</span>
            </a>
        </li>
        <li class="nav-main-item mt-2">
            <a class="nav-main-link {{Request::is('main/kategori') ? 'active' : ''}}" href="/main/kategori">
                <i class="nav-main-link-icon fa fa-align-justify ml-1"></i>
                <span class="nav-main-link-name ml-1">Kategori</span>
            </a>
        </li>
    </ul>
</div>
