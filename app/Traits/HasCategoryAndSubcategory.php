<?php

namespace App\Traits;

use App\Models\ModuleCategorySubcategory;

trait HasCategoryAndSubcategory
{
    /**
     * Explode category_id and subcategory_id for editing.
     *
     * @param $model
     * @return array
     */
    // public function getCategoryAndSubcategory($model)
    // {
    //     return [
    //         'selectedCategories' => explode(',', $model->category_id),
    //         'selectedSubcategories' => explode(',', $model->subcategory_id),
    //     ];
    // }

    // /**
    //  * Implode category_id and subcategory_id before saving.
    //  *
    //  * @param array $data
    //  * @return array
    //  */
    // public function setCategoryAndSubcategory($data)
    // {
    //     $data['category_id'] = implode(',', $data['category_id']);
    //     $data['subcategory_id'] = implode(',', $data['subcategory_id']);

    //     return $data;
    // }

    // 🔹 Automatically convert category_id (string) into an array when retrieving
    public function getCategoryIdAttribute($value)
    {
        return explode(',', $value);
    }

    // 🔹 Automatically convert subcategory_id (string) into an array when retrieving
    public function getSubcategoryIdAttribute($value)
    {
        return explode(',', $value);
    }

    // 🔹 Automatically convert category_id (array) into a string when saving
    public function setCategoryIdAttribute($value)
    {
        if (is_array($value)) {
            // Filter out null or empty values
            $filtered = array_filter($value, function ($val) {
                return !is_null($val) && $val !== '';
            });

            $this->attributes['category_id'] = implode(',', $filtered);
        } else {
            $this->attributes['category_id'] = $value;
        }
    }

    // 🔹 Automatically convert subcategory_id (array) into a string when saving
    public function setSubcategoryIdAttribute($value)
    {
        if (is_array($value)) {
            // Filter out null or empty values
            $filtered = array_filter($value, function ($val) {
                return !is_null($val) && $val !== '';
            });

            $this->attributes['subcategory_id'] = implode(',', $filtered);
        } else {
            $this->attributes['subcategory_id'] = $value;
        }
    }

    public function moduleCategorySubcategory()
    {
        return $this->morphMany(ModuleCategorySubcategory::class, 'module', 'module_type', 'module_id');
    }
}
