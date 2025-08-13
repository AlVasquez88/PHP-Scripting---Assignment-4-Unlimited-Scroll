<?php

/**
 * @author Alvin Vasquez, 000857238
 * @version 202525.00
 * @package quotes.php
 * Date: 2025-07-29
 * 
 * Statement of Authorship: I Alvin Vasquez, 000857238, certify that this material
 * is my original work. No other person's work has been used without suitable acknowledgement
 * and I have not made my work available to anyone else.
 * 
 * Summary: This script is a massive web scrolling application containing quotes from famous 
 * people. 
 * 
 * 1. To establish PDO connection to the quotes database.
 * 2. To create the query that can display the author and the quote through data validation and matching 
 *    via database to the client.
 */


#Question 1:

//===========================================================================================================
// JSON Header
header('Content-Type: application/json; charset=utf-8');


//============================================================================================================

// Establish PDO connection 
$db_name = "10260_assignment_4";
$db_user = "root";
$db_password = '';
try {
    $database_handle = new PDO(
        "mysql:host=localhost; dbname=$db_name",
        $db_user,
        $db_password
    );
    http_response_code(200);
} catch (Exception $e) {
    http_response_code(500);
    echo "ERROR: Could not connect to the database. {$e->getMessage()}";
    exit(0);
}

//==============================================================================================================

//Validate the pages
$page = Filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]] );
//set the page at 1
if($page === false || $page === null){
    $page = 1;
}

//Define the pages
$limit = 20;
$offset = ($page -1) * $limit;

//Prepare and execute the JSON Query
$query = "SELECT a.author_name, q.quote_text FROM quotes AS q LEFT JOIN authors AS a ON q.author_id = a.author_id ORDER BY q.quote_id ASC LIMIT :limit OFFSET :offset";
$statement = $database_handle->prepare($query);
$statement->bindValue(':limit', $limit, PDO::PARAM_INT);
$statement->bindValue(':offset', $offset, PDO::PARAM_INT);
$statement->execute();

//=========================================================================================================================================================================

//create the card collection
$cards = [];
while($row = $statement->fetch(PDO::FETCH_ASSOC)){
    $cards[] = render_card( 
        $row['author_name'], 
        $row['quote_text']
    );     
}

//display the cards
echo json_encode($cards);
exit;




//===========================================================================================================
#Functions

/**
 * Summary of render_card: creates and displays the card in HTML format using BootStrap 5 Illustration. 
 * @param string $author_name is the name of the author from the author's table database.
 * @param string $quoted_text are the text related to the author from the quote's table database.
 * @return string a colored html format diplay of a card with the author and the quote to that author.
 */
function render_card( string $author_name, string $quoted_text):string{
    //sanitize the author and the quote
    $author = htmlspecialchars($author_name, ENT_QUOTES, 'UTF-8');
    $text = htmlspecialchars($quoted_text, ENT_QUOTES, 'UTF-8');

    
    //draw and illustrate the design via HTML elements and Bootstrap design
    return <<<HTML
<div class="card mb-3 a4card w-100" style="background-color: skyblue;">
    <div class="card-header" style="background-color: gold; color: #E62E00;">{$author}</div>
    <div class="card-body d-flex align-items-center">
        <p class="card-text w-100" style="color:  #E62E00;">{$text}</p>
    </div>
</div>
HTML;
}
?>