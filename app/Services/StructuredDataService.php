<?php

namespace App\Services;

class StructuredDataService
{
    public function generate($type, $data)
    {
        switch ($type) {
            case 'service':
                return $this->getServiceSchema($data);
            case 'blog':
                return $this->getBlogSchema($data);
            case 'course':
                return $this->getCourseSchema($data);
            case 'industry':
                return $this->getIndustrySchema($data);
            case 'caseStudy':
                    return $this->getCaseStudySchema($data);
            default:
                return null;
        }
    }

    private function getServiceSchema($service)
    {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "Service",
            "name" => $service->title,
            "description" => $service->description,
            "provider" => [
                "@type" => "Organization",
                "name" => config('app.name'),
            ]
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function getBlogSchema($blog)
    {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "BlogPosting",
            "headline" => $blog->title,
            "image" => asset('uploads/blogs/' . $blog->image),
            "author" => [
                "@type" => "Person",
                "name" => "Admin"
            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => config('app.name'),
            ],
            "datePublished" => $blog->created_at->toIso8601String(),
            "description" => $blog->short_description
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function getCourseSchema($course)
    {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "Course",
            "name" => $course->heading,
            "provider" => [
                "@type" => "Organization",
                "name" => config('app.name'),
            ],
            "description" => $course->requirements,
            "offers" => [
                "@type" => "Offer",
                "price" => $course->course_price,
                "priceCurrency" => "USD",
            ]
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function getIndustrySchema($industry)
    {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "Industry",
            "headline" => $industry->title,
            "image" => asset('uploads/logos/' . $industry->logo),
            "author" => [
                "@type" => "Person",
                "name" => "Admin"
            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => config('app.name'),
            ],
            "datePublished" => $industry->created_at->toIso8601String(),
            "description" => $industry->short_description
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function getCaseStudySchema($caseStudy)
    {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "Industry",
            "headline" => $caseStudy->title,
            "image" => asset('uploads/images/' . $caseStudy->image),
            "author" => [
                "@type" => "Person",
                "name" => "Admin"
            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => config('app.name'),
            ],
            "datePublished" => $caseStudy->created_at->toIso8601String(),
            "description" => $caseStudy->short_description
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
