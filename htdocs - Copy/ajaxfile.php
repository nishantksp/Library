<?php
//include 'config.php';\
require ('include/dbcon.php');

## Read value
$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length']; // Rows display per page
$columnIndex = $_POST['order'][0]['column']; // Column index
$columnName = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder = $_POST['order'][0]['dir']; // asc or desc
$searchValue = mysqli_real_escape_string($con,$_POST['search']['value']); // Search value

## Search 
$searchQuery = " ";
if($searchValue != ''){
	$searchQuery = " and (book_title like '%".$searchValue."%' or 
        author like '%".$searchValue."%' or book_barcode like '%".$searchValue."%' or 
        publisher_name like'%".$searchValue."%' ) ";
}

## Total number of records without filtering
$sel = mysqli_query($con,"select count(*) as allcount from book");
$records = mysqli_fetch_assoc($sel);
$totalRecords = $records['allcount'];

## Total number of records with filtering
$sel = mysqli_query($con,"select count(*) as allcount from book WHERE 1 ".$searchQuery);
$records = mysqli_fetch_assoc($sel);
$totalRecordwithFilter = $records['allcount'];

## Fetch records
$empQuery = "select * from book WHERE 1 ".$searchQuery." order by ".$columnName." ".$columnSortOrder." limit ".$row.",".$rowperpage;
$empRecords = mysqli_query($con, $empQuery);


$data = array();

while ($row = mysqli_fetch_assoc($empRecords)) {
    $data[] = array(
            "book_id"=>$row['book_id'],
    		"book_barcode"=>$row['book_barcode'],
    		"book_title"=>$row['book_title'],
    		"isbn"=>$row['isbn'],
            "author"=>$row['author'],
            "purchase_date"=>$row['purchase_date'],
            "price"=>$row['price'],
            "bill_number"=>$row['bill_number'],
            "total_book_copies"=>$row['total_book_copies'],
            "book_copies"=>$row['book_copies'],
            "category_id"=>$row['category_id'],
            "status"=>$row['status'],
            "date_added"=>date("M d, Y ", strtotime($row['date_added'])),
            "remarks"=>$row['remarks']
    	);
}

## Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);
