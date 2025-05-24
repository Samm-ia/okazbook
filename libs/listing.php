<?php

function getListings():array

{
    return [
        ["title" => "Love on the Brain","price" => 30,"image" => "love on brain.jpeg", "description" => "test description"],
        ["title" => "Test2","price" => 20,"image" => "love on brain.jpeg", "description" => "test description"],
        ["title" => "Test3","price" => 37,"image" => "love on brain.jpeg", "description" => "test description"],
    ];

}

function getListingById (int $id):array
{
   $listings= getListings();
   return $listings($id);

}
