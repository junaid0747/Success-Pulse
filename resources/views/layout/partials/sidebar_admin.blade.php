  <!-- Desktop sidebar -->

  <aside class="z-20 hidden w-64 overflow-y-auto bg-white dark:bg-gray-800 md:block flex-shrink-0">
      <div class="w-40 md:w-20 h-20">
          <a class="ml-6  w-40 md:w-8 h-8" href="#">
              <div class="w-40 md:w-20 h-20">
                  <img class="w-40 md:w-20 h-20"
                      src="{{ $navLogo ?? URL::asset('assets_frontend/assets/Logo-black.png') }}" alt="">
              </div>

          </a>
      </div>
      <div class="py-4 text-gray-500 dark:text-gray-400">

          <ul class="mt-6">
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                      href="{{ route('admin.dashboard') }}">
                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                          </path>
                      </svg>
                      <span class="ml-4">Dashboard</span>
                  </a>
              </li>
          </ul>
          <ul>
              @if (auth()->user()->can('manage_roles_and_permission'))
                  <li class="relative px-6 py-3 ">
                      @if (Request::is('admin/roles/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/roles/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.roles.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Roles & Permissions</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_users'))
                  <li class="relative px-6 py-3 ">
                      @if (Request::is('admin/users/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/users/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.users.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Users</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_categories'))
                  <li class="relative px-6 py-3 ">
                      @if (Request::is('admin/category/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/category/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.category.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Category</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_subcategories'))
                  <li class="relative px-6 py-3 ">
                      @if (Request::is('admin/subcategory/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/subcategory/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.subcategory.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Subcategory</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_interviews'))
                  <li class="relative px-6 py-3 ">
                      @if (Request::is('admin/interviews/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/interviews/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.interviews.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Interviews</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_success_stories'))
                  <li class="relative px-6 py-3 ">
                      @if (Request::is('admin/success-stories/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/success-stories/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.success.stories.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Success Stories</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_business_ideas'))
                  <li class="relative px-6 py-3 ">
                      @if (Request::is('admin/business-ideas/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/business-ideas/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.business.ideas.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Business Ideas</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_business_news'))
                  <li class="relative px-6 py-3 ">
                      @if (Request::is('admin/business-news/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/business-news/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.business.news.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Business News</span>
                      </a>
                  </li>
              @endif
              {{-- @if (auth()->user()->can('manage_blogs')) --}}
                  <li class="relative px-6 py-3">
                      @if (Request::is('admin/blogs/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/blogs/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.blogs.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Blogs</span>
                      </a>
                  </li>
                  <li class="relative px-6 py-3">
                    @if (Request::is('admin/resources/index'))
                        <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                            aria-hidden="true"></span>
                    @endif
                    <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/resources/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                        href="{{ route('admin.resources.index') }}">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                        <span class="ml-4">Resources</span>
                    </a>
                </li>
                <li class="relative px-6 py-3">
                    @if (Request::is('admin/book/index'))
                        <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                            aria-hidden="true"></span>
                    @endif
                    <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/book/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                        href="{{ route('admin.book.index') }}">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                            </path>
                        </svg>
                        <span class="ml-4">Books</span>
                    </a>
                </li>
              {{-- @endif --}}
              @if (auth()->user()->can('manage_courses'))
                  <li class="relative px-6 py-3">
                      @if (Request::is('admin/courses/*'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <button
                          class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/courses/*') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          @click="togglePagesMenu" aria-haspopup="true">
                          <span class="inline-flex items-center">
                              <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                  stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                  stroke="currentColor">
                                  <path
                                      d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z">
                                  </path>
                              </svg>
                              <span class="ml-4">Courses</span>
                          </span>
                          <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd"
                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                  clip-rule="evenodd"></path>
                          </svg>
                      </button>
                      <template x-if="isPagesMenuOpen">
                          <ul x-transition:enter="transition-all ease-in-out duration-300"
                              x-transition:enter-start="opacity-25 max-h-0"
                              x-transition:enter-end="opacity-100 max-h-xl"
                              x-transition:leave="transition-all ease-in-out duration-300"
                              x-transition:leave-start="opacity-100 max-h-xl"
                              x-transition:leave-end="opacity-0 max-h-0"
                              class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900"
                              aria-label="submenu">
                              <li class="relative px-6 py-3">
                                  @if (Request::is('admin/dashboard'))
                                      <span
                                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                                          aria-hidden="true"></span>
                                  @endif
                                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                                      href="{{ route('admin.courses.index') }}">
                                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                          stroke="currentColor">
                                          <path
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                          </path>
                                      </svg>
                                      <span class="ml-4">Courses</span>
                                  </a>
                              </li>

                              <li class="relative px-6 py-3">
                                  @if (Request::is('admin/dashboard'))
                                      <span
                                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                                          aria-hidden="true"></span>
                                  @endif
                                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                                      href="{{ route('admin.courses.key.aspects.index') }}">
                                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                          stroke="currentColor">
                                          <path
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                          </path>
                                      </svg>
                                      <span class="ml-4">Courses Key Aspects</span>
                                  </a>
                              </li>
                              <li class="relative px-6 py-3">
                                  @if (Request::is('admin/dashboard'))
                                      <span
                                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                                          aria-hidden="true"></span>
                                  @endif
                                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                                      href="{{ route('admin.courses.key.concept.index') }}">
                                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                          stroke="currentColor">
                                          <path
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                          </path>
                                      </svg>
                                      <span class="ml-4">Courses Key Concepts</span>
                                  </a>
                              </li>
                              <li class="relative px-6 py-3">
                                  @if (Request::is('admin/dashboard'))
                                      <span
                                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                                          aria-hidden="true"></span>
                                  @endif
                                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                                      href="{{ route('admin.courses.syllabus.index') }}">
                                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                          stroke="currentColor">
                                          <path
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                          </path>
                                      </svg>
                                      <span class="ml-4">Courses Syllabus</span>
                                  </a>
                              </li>
                              <li class="relative px-6 py-3">
                                  @if (Request::is('admin/dashboard'))
                                      <span
                                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                                          aria-hidden="true"></span>
                                  @endif
                                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                                      href="{{ route('admin.courses.faqs.index') }}">
                                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                          stroke="currentColor">
                                          <path
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                          </path>
                                      </svg>
                                      <span class="ml-4">Courses FAQs</span>
                                  </a>
                              </li>
                              <li class="relative px-6 py-3">
                                  @if (Request::is('admin/dashboard'))
                                      <span
                                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                                          aria-hidden="true"></span>
                                  @endif
                                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                                      href="{{ route('admin.courses.learner.stories.index') }}">
                                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                          stroke="currentColor">
                                          <path
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                          </path>
                                      </svg>
                                      <span class="ml-4">Courses Learner Stories</span>
                                  </a>
                              </li>
                              <li class="relative px-6 py-3">
                                  @if (Request::is('admin/dashboard'))
                                      <span
                                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                                          aria-hidden="true"></span>
                                  @endif
                                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                                      href="{{ route('admin.courses.certifications.index') }}">
                                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                          stroke="currentColor">
                                          <path
                                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                          </path>
                                      </svg>
                                      <span class="ml-4">Courses Certifications</span>
                                  </a>
                              </li>
                          </ul>
                      </template>
                  </li>
              @endif
              @if (auth()->user()->can('manage_faqs'))
                  <li class="relative px-6 py-3">
                      @if (Request::is('admin/faqs/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/faqs/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.faqs.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">FAQS</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('settings'))
                  <li class="relative px-6 py-3">
                      @if (Request::is('admin/setting/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/setting/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.setting.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Pages Setting</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_basic_setting'))
                  <li class="relative px-6 py-3">
                      @if (Request::is('admin/basic-setting/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/basic-setting/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.basic.setting.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Basic Setting</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_about_us'))
                  <li class="relative px-6 py-3">
                      @if (Request::is('admin/about-us/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/about-us/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.about.us.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>

                          <span class="ml-4">About Us</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_meta_tags'))
                  <li class="relative px-6 py-3">
                      @if (Request::is('admin/metaTag/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/metaTag/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.meta.tag.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Meta Tags</span>
                      </a>
                  </li>
              @endif
              @if (auth()->user()->can('manage_privacy_policy'))
                  <li class="relative px-6 py-3">
                      @if (Request::is('admin/privacy-policy/index'))
                          <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                              aria-hidden="true"></span>
                      @endif
                      <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/privacy-policy/index') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                          href="{{ route('admin.privacy.policy.index') }}">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                              </path>
                          </svg>
                          <span class="ml-4">Privacy Policy</span>
                      </a>
                  </li>
              @endif
          </ul>
      </div>
  </aside>
  <!-- Mobile sidebar -->
  <!-- Backdrop -->
  <div x-show="isSideMenuOpen" x-transition:enter="transition ease-in-out duration-150"
      x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
      x-transition:leave="transition ease-in-out duration-150" x-transition:leave-start="opacity-100"
      x-transition:leave-end="opacity-0"
      class="fixed inset-0 z-10 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center"></div>
  <aside class="fixed inset-y-0 z-20 flex-shrink-0 w-64 mt-16 overflow-y-auto bg-white dark:bg-gray-800 md:hidden"
      x-show="isSideMenuOpen" x-transition:enter="transition ease-in-out duration-150"
      x-transition:enter-start="opacity-0 transform -translate-x-20" x-transition:enter-end="opacity-100"
      x-transition:leave="transition ease-in-out duration-150" x-transition:leave-start="opacity-100"
      x-transition:leave-end="opacity-0 transform -translate-x-20" @click.away="closeSideMenu"
      @keydown.escape="closeSideMenu">
      <div class="py-4 text-gray-500 dark:text-gray-400">
          <div class="w-40 md:w-20 h-20">
              <a class="ml-6  w-40 md:w-8 h-8" href="#">
                  <div class="w-40 md:w-20 h-20">
                      <img class="w-40 md:w-20 h-20"
                          src="{{ $navLogo ?? URL::asset('assets_frontend/assets/Logo-black.png') }}" alt="">
                  </div>

              </a>
          </div>
          <ul class="mt-6">
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                      aria-hidden="true"></span>
                  <a class="inline-flex items-center w-full text-sm font-semibold text-gray-800 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 dark:text-gray-100"
                      href="index.html">
                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                          </path>
                      </svg>
                      <span class="ml-4">Dashboard</span>
                  </a>
              </li>
          </ul>
          <ul>
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                      href="forms.html">
                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                          </path>
                      </svg>
                      <span class="ml-4">Forms</span>
                  </a>
              </li>
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                      href="cards.html">
                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path
                              d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                          </path>
                      </svg>
                      <span class="ml-4">Cards</span>
                  </a>
              </li>
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                      href="charts.html">
                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                          <path d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                      </svg>
                      <span class="ml-4">Charts</span>
                  </a>
              </li>
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                      href="buttons.html">
                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path
                              d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122">
                          </path>
                      </svg>
                      <span class="ml-4">Buttons</span>
                  </a>
              </li>
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                      href="modals.html">
                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path
                              d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                          </path>
                      </svg>
                      <span class="ml-4">Modals</span>
                  </a>
              </li>
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <a class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200  {{ Request::is('admin/dashboard') ? 'dark:text-white text-gray-800' : ' dark:text-gray-800' }}"
                      href="tables.html">
                      <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                          stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                      </svg>
                      <span class="ml-4">Tables</span>
                  </a>
              </li>
              <li class="relative px-6 py-3">
                  @if (Request::is('admin/dashboard'))
                      <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"></span>
                  @endif
                  <button
                      class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200"
                      @click="togglePagesMenu" aria-haspopup="true">
                      <span class="inline-flex items-center">
                          <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                              stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                              <path
                                  d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z">
                              </path>
                          </svg>
                          <span class="ml-4">Pages</span>
                      </span>
                      <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd"
                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                              clip-rule="evenodd"></path>
                      </svg>
                  </button>
                  <template x-if="isPagesMenuOpen">
                      <ul x-transition:enter="transition-all ease-in-out duration-300"
                          x-transition:enter-start="opacity-25 max-h-0" x-transition:enter-end="opacity-100 max-h-xl"
                          x-transition:leave="transition-all ease-in-out duration-300"
                          x-transition:leave-start="opacity-100 max-h-xl" x-transition:leave-end="opacity-0 max-h-0"
                          class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900"
                          aria-label="submenu">
                          <li
                              class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200">
                              <a class="w-full" href="pages/login.html">Login</a>
                          </li>
                          <li
                              class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200">
                              <a class="w-full" href="pages/create-account.html">
                                  Create account
                              </a>
                          </li>
                          <li
                              class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200">
                              <a class="w-full" href="pages/forgot-password.html">
                                  Forgot password
                              </a>
                          </li>
                          <li
                              class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200">
                              <a class="w-full" href="pages/404.html">404</a>
                          </li>
                          <li
                              class="px-2 py-1 transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200">
                              <a class="w-full" href="pages/blank.html">Blank</a>
                          </li>
                      </ul>
                  </template>
              </li>
          </ul>
          <div class="px-6 my-6">
              <button
                  class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                  Create account
                  <span class="ml-2" aria-hidden="true">+</span>
              </button>
          </div>
      </div>
  </aside>
