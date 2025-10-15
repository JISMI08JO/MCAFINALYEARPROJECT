<?php
// app/Libraries/SearchLibrary.php

namespace App\Libraries;

use App\Models\SearchModel;

class SearchLibrary
{
    public function search(SearchModel $searchModel, array $criteria)
    {
        // Use the provided model and criteria to perform the search
        return $searchModel->search($criteria);
    }
}

?>