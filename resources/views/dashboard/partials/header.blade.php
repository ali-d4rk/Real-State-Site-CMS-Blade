        <header class="mb-3">
          <a href="#" class="burger-btn d-block d-xl-none">
            <i class="bi bi-justify fs-3"></i>
          </a>

                    <div class="dropdown float-end">
            <a
              href="#"
              data-bs-toggle="dropdown"
              aria-expanded="false"
              class="d-flex align-items-center"
            >
              <div class="user-menu d-flex">
                <div class="user-img d-flex align-items-center">
                  <div class="avatar avatar-md">
                        <img
                            src="{{ asset('admin_assets/compiled/jpg/1.jpg') }}"
                            alt="Logo"
                            srcset=""
                        />                  </div>
                  <div class="d-none d-md-block dropdown-toggle ps-2">
                    <h6 class="font-bold mb-0">John Duck</h6>
                  </div>
                </div>
              </div>
            </a>
            <ul
              class="dropdown-menu dropdown-menu-end"
              aria-labelledby="dropdownMenuButton"
              style="min-width: 11rem"
            >
              <li>
                <h6 class="dropdown-header">Hello, John!</h6>
              </li>
              <li>
                <a class="dropdown-item" href="{{route('profile.show')}}"
                  ><i class="iconly-boldProfile me-2"></i> Account</a
                >
              </li>
              <li><hr class="dropdown-divider" /></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <a class="dropdown-item" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="iconly-boldLogout me-2"></i>
                    Log Out
                  </a>
                </form>
              </li>
            </ul>
          </div>
        </header>
