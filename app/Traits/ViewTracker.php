<?PHP

namespace App\Traits;

use App\Models\Views;
use Illuminate\Http\Request;


trait ViewTracker
{
    public function trackView($viewId, $viewType, Request $request)
    {
        $userIp = $request->ip();
        $userAgent = $request->header('User-Agent');

        // Check if the user has already viewed this content
        $existingView = Views::where('view_id', $viewId)
                                        ->where('view_type', $viewType)
                                        ->where('ip_address', $userIp)
                                        ->where('user_agent', $userAgent)
                                        ->first();

        if (!$existingView) {
            // Store new view record
            Views::create([
                'view_id'    => $viewId,
                'view_type'  => $viewType,
                'ip_address' => $userIp,
                'user_agent' => $userAgent,
            ]);

            // Increment views count in the respective model
            $this->incrementViewCount($viewId, $viewType);
        }
    }

    private function incrementViewCount($viewId, $viewType)
    {
        $modelClass = match ($viewType) {
            'blog' => \App\Models\Blog::class,
            'interview' => \App\Models\Interview::class,
            'business_idea' => \App\Models\BusinessIdeas::class,
            'business_news' => \App\Models\BusinessIdeas::class,
            'success_story' => \App\Models\BusinessIdeas::class,
            'resource' => \App\Models\Resource::class,
            default => null,
        };

        if ($modelClass) {
            $model = $modelClass::find($viewId);
            if ($model) {
                $model->increment('views');
            }
        }
    }
}
