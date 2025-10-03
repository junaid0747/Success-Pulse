@if ($caseStudies && $caseStudies->isNotEmpty())
@foreach ($caseStudies as $caseStudy)
    <div
        class="mt-12 flex flex-col {{ $loop->iteration % 2 == 0 ? 'lg:flex-row-reverse' : 'lg:flex-row' }} items-center">
        <!-- Image Section -->
        <div class="lg:w-1/2  {{ $loop->iteration % 2 == 0 ? 'lg:mt-0  lg:pl-12' : '' }}">
            <img alt="Group of people working with robotic equipment in a manufacturing setting"
                class="rounded-lg shadow-lg w-[353px] h-[290px] sm:w-[621px] sm:h-[507px]"
                src="{{ $caseStudy->image ?? URL::asset('assets_frontend/assets/case-studies/img-2.png') }}" />
        </div>
        <!-- Content Section -->
        <div class="lg:w-1/2 lg:pl-12 mt-8 lg:mt-0 ">

            <span class="bg-[#FFCFC1] text-xs font-bold uppercase rounded-full p-2">
                {{ $caseStudy->tag ?? '' }}
            </span>
            <h3 class="text-[30px]/[43.35px] sm:text-[35px]/[55px] font-medium my-8">
                {{ $caseStudy->title ?? '' }}
            </h3>
            <div class="h-[200px] text-[#150C28] text-[20px]/[28.9px] font-normal  overflow-hidden ">
                <p class="text-[#150C28] text-[20px]/[28.9px] font-normal mt-4 ">
                    {!! $caseStudy->description ?? '' !!}
                </p>
            </div>


            <a class="text-color-one w-[222px] h-[42px] inline-block mt-8 px-2 py-3 border border-orange-600 text-center text-[15px]/[21.68px] font-medium hover:text-orange-600 hover:bg-orange-200 transition-colors duration-300"
                href="{{ route('case-studies-detail', $caseStudy->id) }}">
                EXPLORE CASE STUDY
                <i class="fas fa-arrow-right ml-2 -rotate-45"></i>
            </a>
        </div>
    </div>
@endforeach
@else
    <div class="text-center items-center">
        <p class="text-start ml-4 font-normal text-lg" style="color: #c72a25;">No data Provided</p>
    </div>
@endif

