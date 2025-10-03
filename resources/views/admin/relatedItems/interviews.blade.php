 <!-- service page tab -->
 <div id="one" class="tab-pane hidden">
     <div class="w-full mx-auto bg-white px-6 rounded-lg shadow-md p-4">
         <h2 class="text-xl font-semibold mb-4 text-gray-800">Relate {{ $parentModel }} with Interviews</h2>

         @if (session('success'))
             <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                 {{ session('success') }}
             </div>
         @endif

         <form action="{{ route('admin.relate.items') }}" method="POST" class="space-y-4">
             @csrf

             <!-- Blog Dropdown -->
             <input type="hidden" name="parent_model" value="{{$parentModel}}">
             <input type="hidden" name="child_model" value="Interview">

             <div>
                 <label class="block font-medium text-gray-700 mb-1" for="parentSelect">Select a {{ $parentModel }}:</label>
                 <select name="parent_id"
                 class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                     <option value="">Select a {{ $parentModel }}</option>
                     @foreach ($data as $item)
                         <option value="{{ $item->id }}">{{ $item->title }}</option>
                     @endforeach
                 </select>
             </div>

             <!-- Interview Checkboxes -->
             <div class="border border-gray-300 p-4 rounded-md bg-gray-50">
                 <h3 class="text-lg font-medium text-gray-800 mb-2">Select Interviews:</h3>
                 @foreach ($interviews as $interview)
                 <div class="flex items-center space-x-2 mb-2">
                     <input type="checkbox" name="child_ids[]" value="{{ $interview->id }}"
                         class="rounded text-blue-600 focus:ring-blue-500"
                         @if ($data->pluck('relatedItems')->flatten()->pluck('related_id')->contains($interview->id)) checked @endif>
                     <label class="text-gray-700">{{ $interview->title }}</label>
                 </div>
             @endforeach

             </div>

             <!-- Submit Button -->
             <button type="submit"
                 class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                 Relate
             </button>
         </form>
     </div>
 </div>
