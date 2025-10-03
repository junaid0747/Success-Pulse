{{-- LOAD MORE BLOGS --}}
@if (Route::is(['blog']))
    <script>
        let offset = 4; // Initial offset
        const limit = 4; // Number of records to fetch per request

        document.querySelector('.load-more').addEventListener('click', function() {
            fetch(`{{ route('blog') }}?offset=${offset}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.length) {
                        const blogContainer = document.querySelector('.blogs-container');
                        data.forEach(blog => {
                            blogContainer.innerHTML += `
                        <div class="bg-white shadow rounded-lg overflow-hidden animate-from-right">
                            <img alt="${blog.title}" class="h-[272px] sm:h-auto  xl:h-[325px] xl:w-full object-cover"
                                src="${blog.image ?? '{{ URL::asset('assets_frontend/assets/case-studies/blog-img-1.png') }}'}" width="600" />
                            <div class="p-4">
                                <p class="text-gray-500 text-sm">${new Date(blog.created_at).toLocaleDateString('en-US', {
                                    month: 'long', day: '2-digit', year: 'numeric'
                                })}</p>
                                <h2 class="text-[25px]/[36.13px] font-medium text-gray-800 mt-2">
                                    ${blog.title ?? ''}
                                </h2>
                                <p class="text-[#505050] text-[18px]/[26.01px] font-normal mt-2">
                                    ${blog.short_description ?? ''}
                                </p>
                                <a class="text-red-500 text-[18px]/[26.01px] font-semibold mt-4 inline-block"
                                    href="/blog-details/${blog.id}">
                                    Read More
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    `;
                        });
                        offset += limit; // Update offset
                    } else {
                        toastr.info('No more blogs to load!', 'Info', {
                            timeOut: 3000
                        });
                    }
                })
                .catch(error => console.error('Error loading more blogs:', error));
        });
    </script>
@endif

@if (Route::is(['resource']))
    <script>
        let offset = 4; // Initial offset
        const limit = 4; // Number of records to fetch per request

        document.querySelector('.load-more-resource').addEventListener('click', function() {
            fetch(`{{ route('resource') }}?offset=${offset}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.length) {
                        const blogContainer = document.querySelector('.resources-container');
                        data.forEach(blog => {
                            blogContainer.innerHTML += `
                        <div class="bg-white shadow rounded-lg overflow-hidden animate-from-right">
                            <img alt="${blog.title}" class="h-[272px] sm:h-auto  xl:h-[325px] xl:w-full object-cover"
                                src="${blog.image ?? '{{ URL::asset('assets_frontend/assets/case-studies/blog-img-1.png') }}'}" width="600" />
                            <div class="p-4">
                                <p class="text-gray-500 text-sm">${new Date(blog.created_at).toLocaleDateString('en-US', {
                                    month: 'long', day: '2-digit', year: 'numeric'
                                })}</p>
                                <h2 class="text-[25px]/[36.13px] font-medium text-gray-800 mt-2">
                                    ${blog.title ?? ''}
                                </h2>
                                <p class="text-[#505050] text-[18px]/[26.01px] font-normal mt-2">
                                    ${blog.short_description ?? ''}
                                </p>
                                <a class="text-red-500 text-[18px]/[26.01px] font-semibold mt-4 inline-block"
                                    href="/blog-details/${blog.id}">
                                    Read More
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    `;
                        });
                        offset += limit; // Update offset
                    } else {
                        toastr.info('No more blogs to load!', 'Info', {
                            timeOut: 3000
                        });
                    }
                })
                .catch(error => console.error('Error loading more blogs:', error));
        });
    </script>
@endif


{{-- LOAD MORE INDUSTRIES --}}
@if (Route::is(['industries-detail']))
    <script>
        let offset = 9; // Initial offset
        const limit = 9; // Number of records to fetch per request

        document.querySelector('.load-more-industries').addEventListener('click', function() {
            fetch(`{{ route('industries-detail') }}?offset=${offset}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.length) {
                        const industriesContainer = document.querySelector('.industries-container');

                        data.forEach(industry => {
                            // Create industry card element
                            const industryCard = document.createElement("div");
                            industryCard.classList.add(
                                "relative", "xl:w-[420px]", "xl:h-[294px]", "bg-white",
                                "rounded-lg",
                                "shadow-custom-3", "p-6", "my-8", "animate-fadeIn"
                            );

                            // Add dynamic border color
                            industryCard.style.border = `1px solid ${industry.color ?? '#152865'}`;

                            // Create icon container
                            const iconContainer = document.createElement("div");
                            iconContainer.classList.add(
                                "absolute", "-top-10", "left-10", "rounded-full",
                                "w-[85px]", "h-[85px]", "flex", "items-center", "justify-center",
                                "shadow-md", "p-4"
                            );
                            iconContainer.style.backgroundColor = industry.color ?? '#152865';

                            // Create image
                            const iconImage = document.createElement("img");
                            iconImage.src = industry.logo ??
                                '{{ asset('assets_frontend/assets/industries/card-icon-1.png') }}';
                            iconImage.alt = "Industry Icon";
                            iconContainer.appendChild(iconImage);

                            // Create title
                            const title = document.createElement("h2");
                            title.classList.add(
                                "text-[30px]", "font-semibold", "py-2", "px-4", "mb-4", "mt-6",
                                "text-left", "uppercase"
                            );
                            title.style.color = industry.color ?? '#152865';
                            title.innerText = industry.title;

                            // Create description section
                            const descriptionContainer = document.createElement("div");
                            descriptionContainer.classList.add("text-left", "px-4");

                            const descriptionTitle = document.createElement("p");
                            descriptionTitle.classList.add("text-[20px]", "font-medium", "mb-2");
                            descriptionTitle.innerText = "Key Applications";

                            const descriptionList = document.createElement("ul");
                            descriptionList.classList.add("list-disc", "list-inside", "text-gray-700");

                            // Ensure description exists and process it
                            if (industry.description) {
                                const descriptionPoints = industry.description.split(
                                    ','); // Split by comma

                                descriptionPoints.forEach(point => {
                                    const listItem = document.createElement("li");
                                    listItem.style.color = industry.color ?? '#152865';

                                    const span = document.createElement("span");
                                    span.classList.add("text-[20px]", "[28.9px]",
                                        "text-[#505050]", "font-normal");
                                    span.innerText = point
                                        .trim(); // Trim to remove any extra spaces

                                    listItem.appendChild(span);
                                    descriptionList.appendChild(listItem);
                                });
                            }

                            // Append descriptionList to your target container (replace `targetElement` with the actual parent element)
                            // document.getElementById("targetElement").appendChild(descriptionList);


                            // Append elements
                            descriptionContainer.appendChild(descriptionTitle);
                            descriptionContainer.appendChild(descriptionList);
                            industryCard.appendChild(iconContainer);
                            industryCard.appendChild(title);
                            industryCard.appendChild(descriptionContainer);
                            industriesContainer.appendChild(industryCard);
                        });

                        offset += limit; // Update offset
                    } else {
                        toastr.info('No more industries to load!', 'Info', {
                            timeOut: 3000
                        });
                    }
                })
                .catch(error => console.error('Error loading more industries:', error));
        });
    </script>
@endif


@if (Route::is(['courses']))
    <script>
        let offset = 9; // Initial offset
        const limit = 9;
        const loadMoreButton = document.querySelector('.load-more');

        loadMoreButton.addEventListener('click', function() {
            fetch(`{{ route('courses') }}?offset=${offset}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.length) {
                        const coursesContainer = document.querySelector('.courses-container');
                        data.forEach(course => {
                            let rating = parseFloat(course.rating || 0).toFixed(1);
                            coursesContainer.innerHTML += `
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden w-full h-[341px] md:w-auto md:h-auto xl:w-[330px] xl:h-[341px]">
                            <div class="relative">
                                <img alt="Course Image" class="w-full h-44 object-cover"
                                    src="${course.image || '{{ asset('assets_frontend/assets/courses-img-1.png') }}'}"
                                    width="320" height="180" />
                                <span class="absolute top-2 left-2 text-white text-xs font-bold px-2 py-1 rounded-full orange-bg">
                                    ${course.tag || ''}
                                </span>
                            </div>
                            <div class="p-4">
                                <h2 class="text-start text-lg font-semibold text-black text-2xl my-4">
                                    ${course.heading || ''}
                                </h2>
                                <div class="flex items-center justify-between mb-6">
                                    <span class="text-sm text-[#626262]">
                                        ${generateStars(rating)}
                                        ${rating}
                                    </span>
                                    <span class="ml-2" style="color: #150C28;">
                                        (${course.enrolled || 0} Enrolled)
                                    </span>
                                </div>
                                <a class="block mt-4 text-center text-sm font-semibold heading-1-color underline"
                                    href="{{ route('course-detail', 0) }}".replace('0', course.id)">
                                    VIEW COURSE
                                </a>
                            </div>
                        </div>`;
                        });
                        offset += limit;
                    } else {
                        toastr.info('No more courses to load!', 'Info', {
                            timeOut: 3000
                        });
                    }
                })
                .catch(error => console.error('Error loading more courses:', error));
        });

        function generateStars(rating) {
            let fullStars = Math.floor(rating);
            let halfStar = rating - fullStars >= 0.5 ? 1 : 0;
            let emptyStars = 5 - (fullStars + halfStar);
            let starsHtml = '';

            for (let i = 0; i < fullStars; i++) {
                starsHtml += '<i class="fas fa-star text-yellow-500"></i>';
            }
            if (halfStar) {
                starsHtml += '<i class="fas fa-star-half-alt text-yellow-500"></i>';
            }
            for (let i = 0; i < emptyStars; i++) {
                starsHtml += '<i class="far fa-star text-yellow-500"></i>';
            }
            return starsHtml;
        }
    </script>
@endif

@if (Route::is(['careers']))
    <script>
        let offset = 9; // Initial offset
        const limit = 9;
        const loadMoreButton = document.querySelector('.load-more');

        loadMoreButton.addEventListener('click', function() {
            fetch(`{{ route('careers') }}?offset=${offset}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.length) {
                        const careersContainer = document.querySelector('.careers-container');
                        data.forEach((career, index) => {
                            let bgColor = index % 2 === 0 ? '#BABDFF' : '#929191';
                            careersContainer.innerHTML += `
                        <div class="flex flex-col sm:flex-row bg-white border rounded-lg p-2 mb-4 shadow-sm xl:h-[158px]">
                            <div class="flex justify-center items-center w-24 h-24 sm:w-28 sm:h-28 md:w-32 md:h-32 xl:w-[138px] xl:h-[138px] rounded-lg" style="background-color: ${bgColor};">
                                <img src="${career.image || '{{ asset('assets_frontend/assets/career-card-logo.png') }}'}" class="w-[138px] h-[138px] xl:w-[138px] xl:h-[138px] object-cover rounded-lg block" />
                            </div>
                            <div class="flex items-center w-full">
                                <div class="ml-4">
                                    <div class="flex justify-between items-center">
                                        <h4 class="text-lg sm:text-xl font-bold text-gray-900">
                                            ${career.job_title || ''}
                                        </h4>
                                        <a href="" class="orange-bg rounded-lg hidden sm:block">
                                            <i class="fas fa-arrow-right text-white ml-auto p-2 transform -rotate-45"></i>
                                        </a>
                                    </div>
                                    <p class="text-gray-600 text-sm xl:w-[370px]">
                                        ${career.job_description || ''}
                                    </p>
                                    <div class="flex flex-wrap items-center mt-2 gap-4">
                                        <div class="flex border items-center px-2.5 py-0.5">
                                            <i><img src="{{ asset('assets_frontend/assets/career-icon-1.png') }}" alt=""></i>
                                            <span class="text-black text-[15px]/[21.68px] font-normal mx-2 rounded">
                                                ${career.job_type || ''}
                                            </span>
                                        </div>
                                        <div class="flex border items-center px-2.5 py-0.5">
                                            <i><img src="{{ asset('assets_frontend/assets/career-icon-2.png') }}" alt=""></i>
                                            <span class="text-black text-[15px]/[21.68px] font-normal mx-2 rounded">
                                                ${career.job_experience || ''}
                                            </span>
                                        </div>
                                        <div class="flex border items-center px-2.5 py-0.5">
                                            <i><img src="{{ asset('assets_frontend/assets/career-icon-3.png') }}" alt=""></i>
                                            <span class="text-black text-[15px]/[21.68px] font-normal mx-2 rounded">
                                                ${career.job_salary || ''}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`;
                        });
                        offset += limit;
                    } else {
                        toastr.info('No more career opportunities to load!', 'Info', {
                            timeOut: 3000
                        });
                    }
                })
                .catch(error => console.error('Error loading more careers:', error));
        });
    </script>
@endif

{{-- get subcategories --}}
{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@if (Route::is(['admin.blogs.create', 'admin.blogs.edit', 'admin.interviews.create', 'admin.interviews.edit', 'admin.business.ideas.create', 'admin.business.ideas.edit', 'admin.business.news.create', 'admin.business.news.edit', 'admin.success.stories.create', 'admin.success.stories.edit', 'admin.courses.create', 'admin.courses.edit', 'admin.resources.create', 'admin.resources.edit']))
    <script>
        $(document).ready(function() {
            $('#categorySelect').on('change', function() {
                var categoryId = $(this).val();

                if (categoryId) {
                    $.ajax({
                        url: '{{ route('get.subcategories') }}',
                        type: 'GET',
                        data: {
                            category_id: categoryId
                        },
                        success: function(response) {
                            $('#subcategorySelect').empty().append(
                                '<option value="">Select Subcategory</option>');
                            $.each(response.subcategories, function(key, subcategory) {
                                $('#subcategorySelect').append('<option value="' +
                                    subcategory.id + '">' + subcategory.name +
                                    '</option>');
                            });
                        }
                    });
                } else {
                    $('#subcategorySelect').empty().append('<option value="">Select Subcategory</option>');
                }
            });
        });
    </script>
@endif --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@if (Route::is([
        'admin.blogs.create',
        'admin.blogs.edit',
        'admin.interviews.create',
        'admin.interviews.edit',
        'admin.business.ideas.create',
        'admin.business.ideas.edit',
        'admin.business.news.create',
        'admin.business.news.edit',
        'admin.success.stories.create',
        'admin.success.stories.edit',
        'admin.courses.create',
        'admin.courses.edit',
        'admin.resources.create',
        'admin.resources.edit',
        'admin.book.create',
        'admin.book.edit',
    ]))
    <script>
        $(document).ready(function() {
            function fetchSubcategories(categorySelect) {
                let categoryId = categorySelect.val();
                let subcategorySelect = categorySelect.closest('.category-subcategory-row').find(
                    '.subcategorySelect');

                if (categoryId) {
                    $.ajax({
                        url: '{{ route('get.subcategories') }}',
                        type: 'GET',
                        data: {
                            category_id: categoryId
                        },
                        success: function(response) {
                            subcategorySelect.empty().append(
                                '<option value="">Select Subcategory</option>');
                            $.each(response.subcategories, function(key, subcategory) {
                                subcategorySelect.append('<option value="' + subcategory.id +
                                    '">' + subcategory.name + '</option>');
                            });
                        }
                    });
                } else {
                    subcategorySelect.empty().append('<option value="">Select Subcategory</option>');
                }
            }

            // Handle category selection change
            $(document).on('change', '.categorySelect', function() {
                fetchSubcategories($(this));
            });

            // Add new category-subcategory row
            $('#add-category').on('click', function() {
                let newRow = `
                <div class="category-subcategory-row">
                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Category</span>
                        <select class="categorySelect block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select"
                            name="category_id[]">
                            <option value="">Select Category</option>
                           @if (!empty($categories) && $categories->count())
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </label>

                    <label class="block mt-4 text-sm">
                        <span class="text-gray-700 dark:text-gray-400">Subcategory</span>
                        <select class="subcategorySelect block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select"
                            name="subcategory_id[]">
                            <option value="">Select Subcategory</option>
                        </select>
                    </label>

                    <button type="button" class="remove-row  text-red-600 mt-6">Remove</button>
                </div>`;

                $('#category-subcategory-container').append(newRow);
            });

            // Remove category-subcategory row
            $(document).on('click', '.remove-row', function() {
                $(this).closest('.category-subcategory-row').remove();
            });
        });
    </script>
@endif

{{-- tabs related --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabButtons = document.querySelectorAll('[data-tab-target]');
        const tabContents = document.querySelectorAll('.tab-pane');

        tabButtons.forEach((button) => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and hide all tab contents
                tabButtons.forEach((btn) => btn.classList.remove('border-gray-300',
                    'text-gray-600'));
                tabContents.forEach((content) => content.classList.add('hidden'));

                // Add active class to the clicked button and show the corresponding tab content
                const target = document.getElementById(button.dataset.tabTarget);
                button.classList.add('border-gray-300', 'text-gray-600');
                target.classList.remove('hidden');
            });
        });
    });
</script>

{{-- search in admin tables --}}
@if (Route::is([
        'admin.blogs.index',
        'admin.interviews.index',
        'admin.business.ideas.index',
        'admin.business.news.index',
        'admin.success.stories.index',
        'admin.courses.index',
        'admin.resources.index',
        'admin.book.index',

    ]))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let searchInput = document.querySelector("[data-search]");
            let tableBody = document.querySelector(searchInput.dataset.table);
            let paginationContainer = document.getElementById("pagination-links");

            function fetchData(url) {
                fetch(url, {
                        headers: {
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    })
                    .then(response => response.json())
                    .then(response => {
                        tableBody.innerHTML = ""; // Clear table
                        response.data.forEach(item => {
                            let role = "Super Admin";

                            if (item.user?.role === "user") {
                                role = "User";
                            } else if (item.user?.role === "admin") {
                                role = "Admin";
                            }

                            tableBody.innerHTML += `
                            <tr class="text-gray-700 dark:text-gray-400">
                                <td class="px-4 py-3">
                                    <img class="object-cover w-8 h-8 rounded-full"
                                        src="${item.image ?? 'https://via.placeholder.com/50'}" alt="">
                                </td>
                                <td class="px-4 py-3 text-sm">${role}</td>
                                <td class="px-4 py-3 text-sm">${item.status ?? ''}</td>
                                <td class="px-4 py-3 text-sm">${item.title ?? ''}</td>
                                <td class="px-4 py-3 text-sm">${item.views ?? ''}</td>
                                <td class="px-4 py-3 text-sm">${item.likes ?? ''}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-4 text-sm">
                                        <a href="${url.replace('/index', '')}/edit/${item.id}" class="text-purple-600">✏️</a>
                                        <a href="#" onclick="confirmDelete(event, '${item.id}')" class="text-red-600">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                        `;
                        });

                        // Update Pagination Links
                        // Update pagination
                        paginationContainer.innerHTML = response.links;
                        attachPaginationEvents();
                    });


            }

            // Search Functionality
            if (searchInput) {
                searchInput.addEventListener("keyup", function() {
                    let query = this.value;
                    let fetchUrl = this.dataset.url + "?query=" + query;
                    fetchData(fetchUrl);
                });
            }

            // Initial Load
            fetchData(searchInput.dataset.url);

            function attachPaginationEvents() {
                document.querySelectorAll("#pagination-links a").forEach(link => {
                    link.addEventListener("click", function(e) {
                        e.preventDefault();
                        let url = this.getAttribute("href");
                        if (url) {
                            fetchData(url);
                        }
                    });
                });
            }

            // Fetch initial data
            fetchData(window.location.href);
        });
    </script>
@endif
@if (Route::is(['admin.users.index']))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let searchInput = document.querySelector("[data-search]");

            if (!searchInput) return;

            searchInput.addEventListener("keyup", function() {
                let query = this.value;
                let fetchUrl = this.dataset.url; // Dynamic URL from `data-url` attribute
                let tableBody = document.querySelector(this.dataset.table); // Get dynamic table selector

                if (!fetchUrl || !tableBody) return;

                fetch(`${fetchUrl}?query=${query}`, {
                        headers: {
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    })
                    .then(response => response.json())
                    .then(response => {
                        tableBody.innerHTML = ""; // Clear table

                        response.data.forEach(item => {
                            tableBody.innerHTML += `
                            <tr class="text-gray-700 dark:text-gray-400">
                                <td class="px-4 py-3">
                                    <img class="object-cover w-8 h-8 rounded-full"
                                        src="${item.image ?? 'https://via.placeholder.com/50'}" alt="">
                                </td>

                                <td class="px-4 py-3 text-sm">${item.role ?? ''}</td>
                                  <td class="px-4 py-3 text-sm">${item.name ?? ''}</td>
                                <td class="px-4 py-3 text-sm">${item.email ?? ''}</td>

                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-4 text-sm">
                                        <a href="${fetchUrl.replace('/index', '')}/edit/${item.id}" class="text-purple-600">✏️</a>
                                        <a href="#" onclick="confirmDelete(event, '${item.id}')" class="text-red-600">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                        `;
                        });
                    });
            });
        });
    </script>
@endif
@if (Route::is(['admin.courses.index']))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let searchInput = document.querySelector("[data-search]");

            if (!searchInput) return;

            searchInput.addEventListener("keyup", function() {
                let query = this.value;
                let fetchUrl = this.dataset.url; // Dynamic URL from `data-url` attribute
                let tableBody = document.querySelector(this.dataset.table); // Get dynamic table selector

                if (!fetchUrl || !tableBody) return;

                fetch(`${fetchUrl}?query=${query}`, {
                        headers: {
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    })
                    .then(response => response.json())
                    .then(response => {
                        tableBody.innerHTML = ""; // Clear table

                        response.data.forEach(item => {
                            tableBody.innerHTML += `
                            <tr class="text-gray-700 dark:text-gray-400">
                                <td class="px-4 py-3">
                                    <img class="object-cover w-8 h-8 rounded-full"
                                        src="${item.image ?? 'https://via.placeholder.com/50'}" alt="">
                                </td>

                                <td class="px-4 py-3 text-sm">${item.tag ?? ''}</td>
                                  <td class="px-4 py-3 text-sm">${item.heading ?? ''}</td>
                                <td class="px-4 py-3 text-sm">${item.enrolled ?? ''}</td>
                                <td class="px-4 py-3 text-sm">${item.rating ?? ''}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-4 text-sm">
                                        <a href="${fetchUrl.replace('/index', '')}/edit/${item.id}" class="text-purple-600">✏️</a>
                                        <a href="#" onclick="confirmDelete(event, '${item.id}')" class="text-red-600">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                        `;
                        });
                    });
            });
        });
    </script>
@endif


{{-- add tags --}}
@if (Route::is([
        'admin.blogs.create',
        'admin.interviews.create',
        'admin.business.ideas.create',
        'admin.business.news.create',
        'admin.success.stories.create',
        'admin.courses.create',
        'admin.resources.create',
        'admin.book.create',
        'admin.blogs.edit',
        'admin.interviews.edit',
        'admin.business.ideas.edit',
        'admin.business.news.edit',
        'admin.success.stories.edit',
        'admin.courses.edit',
        'admin.resources.edit',
        'admin.book.edit',

    ]))
<script>

    document.addEventListener('DOMContentLoaded', function () {
    const tagButtons = document.querySelectorAll('.tag-button');
    const tagsInput = document.getElementById('tags-input');
    const selectedTagsList = document.getElementById('selected-tags-list');

    let currentTags = tagsInput.value ? tagsInput.value.split(',') : [];

    // Function to add tag to UI and input field
    function addTag(tag) {
        if (!currentTags.includes(tag)) {
            currentTags.push(tag);
            tagsInput.value = currentTags.join(',');

            const tagItem = document.createElement('li');
            tagItem.textContent = tag;
            tagItem.classList.add('selected-tag');
            tagItem.setAttribute('data-tag', tag);

            const removeButton = document.createElement('button');
            removeButton.textContent = 'x';
            removeButton.classList.add('remove-tag');
            tagItem.appendChild(removeButton);

            selectedTagsList.appendChild(tagItem);
        }
    }

    // Function to remove tag
    function removeTag(tag) {
        currentTags = currentTags.filter(item => item !== tag);
        tagsInput.value = currentTags.join(',');

        const tagItemToRemove = selectedTagsList.querySelector(`[data-tag="${tag}"]`);
        if (tagItemToRemove) {
            selectedTagsList.removeChild(tagItemToRemove);
        }
    }

    // Handle click event on tag buttons
    tagButtons.forEach(button => {
        button.addEventListener('click', function () {
            const tag = button.getAttribute('data-tag');
            if (currentTags.includes(tag)) {
                removeTag(tag);
            } else {
                addTag(tag);
            }
        });
    });

    // ✅ Fix: Use event delegation to handle dynamically added elements
    selectedTagsList.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-tag')) {
            const tag = event.target.parentElement.getAttribute('data-tag');
            removeTag(tag);
        }
    });

    // Prepopulate selected tags on page load
    currentTags.forEach(tag => addTag(tag));
});


    </script>
@endif
