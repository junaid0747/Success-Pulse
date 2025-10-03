      <!--====== jquery js ======-->

      <script src="{{ URL::asset('/assets_frontend/js/vendor/modernizr-3.6.0.min.js') }}"></script>
      <script src="{{ URL::asset('/assets_frontend/js/vendor/jquery-1.12.4.min.js') }}"></script>

      <!--====== Bootstrap js ======-->
      <script src="{{ URL::asset('/assets_frontend/js/bootstrap.min.js') }}"></script>
      <script src="{{ URL::asset('/assets_frontend/js/popper.min.js') }}"></script>

      <!--====== Slick js ======-->
      <script src="{{ URL::asset('/assets_frontend/js/slick.min.js') }}"></script>

      <!--====== nice select js ======-->
      <script src="{{ URL::asset('/assets_frontend/js/jquery.nice-select.min.js') }}"></script>

      <!--====== Isotope js ======-->
      <script src="{{ URL::asset('/assets_frontend/js/isotope.pkgd.min.js') }}"></script>

      <!--====== Images Loaded js ======-->
      <script src="{{ URL::asset('/assets_frontend/js/imagesloaded.pkgd.min.js') }}"></script>

      <!--====== Magnific Popup js ======-->
      <script src="{{ URL::asset('/assets_frontend/js/jquery.magnific-popup.min.js') }}"></script>

      <!--====== Main js ======-->
      <script src="{{ URL::asset('/assets_frontend/js/main.js') }}"></script>

      <script src="https://cdn.tiny.cloud/1/0ec2smezupyskg1tixrmbagf9wvf11498wruijzxoowcpgpr/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

      <!-- Place the following <script> and <textarea> tags your HTML's <body> -->
      <script>
        tinymce.init({
          selector: 'textarea',
          plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
          toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        });
      </script>

      <!-- Toastr JS -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
      <script>
          toastr.options = {
              "closeButton": true,
              "progressBar": true,
              "positionClass": "toast-top-right",
              "timeOut": "3000"
          };

          @if (session('success'))
              toastr.success("{{ session('success') }}");
          @endif
          @if (session('error'))
              toastr.error("{{ session('error') }}");
          @endif
      </script>


      {{-- frontend file upload script --}}
      <script>
          $(document).ready(function() {
              $(document).on('change', '.img-input', function() {
                  var input = $(this);
                  var label = input.val().replace(/\\/g, '/').replace(/.*\//, '');
                  var textInput = input.closest('.input-group').find(':text');

                  if (textInput.length) {
                      textInput.val(label);
                  }

                  var targetPreview = input.data('target'); // Get the preview target
                  if (this.files && this.files[0]) {
                      var reader = new FileReader();
                      reader.onload = function(e) {
                          $(targetPreview).attr('src', e.target.result);
                      }
                      reader.readAsDataURL(this.files[0]);
                  }
              });
          });
      </script>


      {{-- get subcategories --}}

      @if (Route::is([
              'user.blogs.create',
              'user.blogs.edit',
              'user.interviews.create',
              'user.interviews.edit',
              'user.business.ideas.create',
              'user.business.ideas.edit',
              'user.business.news.create',
              'user.business.news.edit',
              'user.success.stories.create',
              'user.success.stories.edit',
          ]))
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
                                  $('#subcategorySelect1').empty().append(
                                      '<option value="">Select Subcategory</option>');
                                  $.each(response.subcategories, function(key, subcategory) {
                                      $('#subcategorySelect1').append('<option value="' +
                                          subcategory.id + '">' + subcategory.name +
                                          '</option>');
                                  });

                                  $('#subcategorySelect1').niceSelect('update');
                              }
                          });
                      } else {
                          $('#subcategorySelect1').empty().append('<option value="">Select Subcategory</option>');
                      }
                  });
              });
          </script>
      @endif

      {{-- delete --}}
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

      <script>
          function confirmDelete(event, routeTemplate, serviceId) {
              event.preventDefault(); // Prevent default action

              Swal.fire({
                  title: 'Are you sure?',
                  text: "You won't be able to revert this!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Yes, delete it!',
                  cancelButtonText: 'Cancel'
              }).then((result) => {
                  if (result.isConfirmed) {
                      // Proceed with deletion
                      const deleteUrl = `${routeTemplate}/${serviceId}`;
                      fetch(deleteUrl, {
                              method: 'DELETE',
                              headers: {
                                  'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                  'Content-Type': 'application/json',
                              },
                          })
                          .then(response => {
                              if (response.ok) {
                                  Swal.fire(
                                      'Deleted!',
                                      'Your record has been deleted.',
                                      'success'
                                  ).then(() => {
                                      // Reload the page or update UI dynamically
                                      location.reload();
                                  });
                              } else {
                                  Swal.fire(
                                      'Error!',
                                      'Failed to delete the record.',
                                      'error'
                                  );
                              }
                          })
                          .catch(error => {
                              Swal.fire(
                                  'Error!',
                                  'An error occurred while deleting the service.',
                                  'error'
                              );
                              console.error('Error:', error);
                          });
                  }
              });
          }
      </script>


      {{-- Like Unlike --}}
      <script>
          document.addEventListener("DOMContentLoaded", function() {
              document.querySelectorAll(".like-btn").forEach(likeBtn => {
                  likeBtn.addEventListener("click", function() {
                      let url = this.dataset.url;
                      let modelType = this.dataset.model;
                      let modelId = this.dataset.id;
                      let heartIcon = this.querySelector("i");
                      let likeCount = this.querySelector(".like-count");
                      let csrfToken = document.head.querySelector('meta[name="csrf-token"]')
                          ?.content || '';

                      fetch(url, {
                              method: "POST",
                              body: JSON.stringify({
                                  model_type: modelType,
                                  model_id: modelId
                              }),
                              headers: {
                                  "Content-Type": "application/json",
                                  "X-CSRF-TOKEN": csrfToken
                              }
                          })
                          .then(response => response.json())
                          .then(data => {
                              if (data.status === "liked") {
                                  heartIcon.classList.add("liked");
                              } else {
                                  heartIcon.classList.remove("liked");
                              }
                              likeCount.textContent = data.total_likes;
                          })
                          .catch(error => console.error("Error:", error));
                  });
              });
          });
      </script>


      {{-- faq dropdown --}}



      <script>
          // Add logic to change the "+" icon to "-" when the answer is expanded
          document.querySelectorAll(".faq-question").forEach(button => {
              button.addEventListener("click", function() {
                  const icon = this.querySelector("span");
                  const isExpanded = this.getAttribute("aria-expanded") === "true";

                  // Reset all icons
                  document.querySelectorAll(".faq-question span").forEach(i => i.textContent = "+");

                  // Toggle icon
                  icon.textContent = isExpanded ? "+" : "-";
              });
          });
      </script>

      @if (Route::is(['business-ideas-detail']))
          @if (session('payment_success_' . $businessIdeasDetail->id))
              <script>
                  document.addEventListener("DOMContentLoaded", function() {
                      // Get the business idea ID
                      let businessIdeaId = "{{ $businessIdeasDetail->id }}";

                      // Check if the document has already been downloaded in localStorage
                      if (!localStorage.getItem("downloaded_" + businessIdeaId)) {
                          // Click the download button
                          document.getElementById("autoDownload").click();

                          // Store in localStorage to prevent re-downloading on refresh
                          localStorage.setItem("downloaded_" + businessIdeaId, "true");
                      }
                  });
              </script>
          @endif
      @endif

      @if (!Route::is([
              'user.blogs.create',
              'user.blogs.edit',
              'user.interviews.create',
              'user.interviews.edit',
              'user.business.ideas.create',
              'user.business.ideas.edit',
              'user.success.stories.create',
              'user.success.stories.edit',
          ]))
          <script>
              document.addEventListener("DOMContentLoaded", function() {
                  const container = document.getElementById("subcategory-list");
                  const scrollLeftBtn = document.querySelector(".scroll-left");
                  const scrollRightBtn = document.querySelector(".scroll-right");

                  scrollLeftBtn.addEventListener("click", function() {
                      container.scrollBy({
                          left: -200,
                          behavior: "smooth"
                      });
                  });

                  scrollRightBtn.addEventListener("click", function() {
                      container.scrollBy({
                          left: 200,
                          behavior: "smooth"
                      });
                  });
              });
          </script>
      @endif

      <script>
          function displayFileName(input) {
              if (input.files.length > 0) {
                  document.getElementById('fileName').innerText = "Selected File: " + input.files[0].name;
              }
          }
      </script>
