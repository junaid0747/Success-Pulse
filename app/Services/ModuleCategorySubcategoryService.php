<?php

namespace App\Services;

use App\Models\ModuleCategorySubcategory;
use App\Models\Subcategory;
use App\Models\ModuleCategorySubcategoryPivot;
use Illuminate\Support\Facades\DB;

class ModuleCategorySubcategoryService
{
    /**
     * Store module-subcategory-category relationships in the pivot table.
     *
     * @param object $module (Instance of Interview, Blog, or BusinessIdea)
     * @param array $subcategoryIds
     * @param string $type (e.g., Interview, Blog, BusinessIdea)
     */
    public function storeModuleCategories($module, array $subcategoryIds, string $type)
    {
        $data = [];

        foreach ($subcategoryIds as $subcat_id) {
            $subcategory = Subcategory::find($subcat_id);
            if ($subcategory) {
                $data[] = [
                    'module_id' => $module->id,
                    'module_type' => get_class($module), // Polymorphic type (e.g., App\Models\Interview)
                    'sub_category_id' => $subcat_id,
                    'category_id' => $subcategory->category_id,
                    'type' => $type,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($data)) {
            ModuleCategorySubcategory::insert($data);
        }
    }

    /**
     * Update module-subcategory-category relationships in the  table.
     *
     * @param object $module (Instance of Interview, Blog, or BusinessIdea)
     * @param array $subcategoryIds
     * @param string $type (e.g., Interview, Blog, BusinessIdea)
     */
    public function updateModuleCategories($module, array $subcategoryIds, string $type)
    {
        // Remove old relationships for this module

        ModuleCategorySubcategory::where('module_id', $module->id)
            ->where('module_type', get_class($module))
            ->delete();

        // Insert new relationships
        $this->storeModuleCategories($module, $subcategoryIds, $type);
    }
}
