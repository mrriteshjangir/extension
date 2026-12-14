<?php
$rapidApiKey = (string) getenv('RAPIDAPI_KEY');
// Initialize a cURL session
$curl = curl_init();

// Set the news type to search for
$newsType = "software%20%language";

// Set cURL options using an array
curl_setopt_array($curl, [
  CURLOPT_URL => "https://free-news.p.rapidapi.com/v1/search?q=" . $newsType . "&lang=en",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_ENCODING => "",
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 30,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => "GET",
  CURLOPT_HTTPHEADER => [
    "X-RapidAPI-Host: free-news.p.rapidapi.com",
    "X-RapidAPI-Key: " . $rapidApiKey
  ],
]);

// Execute the cURL session and store the response
$response = $rapidApiKey !== '' ? curl_exec($curl) : false;

// Check for errors
$err = curl_error($curl);

// Close the cURL session
curl_close($curl);

// If there's an error, display it. Otherwise, display the news data
if ($err) {
  echo "cURL Error #:" . $err;
} else {

  // Parse the JSON response into an object
  $NewsData = json_decode($response);

  // Initialize variables
  $news_count = 0;
  $news_html = '';
  $defaultImg = 'https://upload.wikimedia.org/wikipedia/commons/d/d1/Image_not_available.png';

  // Loop through each article and create the HTML markup for the news carousel
  foreach (($NewsData->articles ?? []) as $News) {

    // Set the active class for the first news item
    $active_class = "";
    if (!$news_count) {
      $active_class = 'active';
      $news_count = 1;
    }

    // Increment the news count
    $news_count++;

    // Build the HTML markup for the news item
    $news_html .= "<div class='carousel-item text-center p-3 pt-0 mt-1 " . $active_class . "'>";
    $news_html .= "<img src='" . ($News->media ?: $defaultImg) . "' class='img-fluid news-media mb-2 rounded' onerror='this.src=" . $defaultImg . "'>";
    $news_html .= "<h5 class='text-primary'>" . $News->title . "</h5>";
    $news_html .= "<h6 class='fw-lighter fst-italic'>Published on " . date('d-M-Y', strtotime($News->published_date)) . "</h6>";
    //$news_html .= "<p>" . $News->summary . "</p>";
    $news_html .= "<a href=" . $News->link . " target='_blank' class='text-decoration-none text-danger'> 
                            <i class='fa fa-hand-o-right me-2' aria-hidden='true'></i> 
                            Read more !
                        </a>
                    </div>";
  }

  // Build the HTML markup for the news carousel and display it
  echo '<div id="carouselExampleDark" class="carousel carousel-dark slide news-block container-md" data-bs-ride="carousel">
  <div class="carousel-inner">
    ' . $news_html . '
  </div>
  <button class="carousel-control-prev text-primary" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
    <span class="carousel-control-next-icon text-primary" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>';
}
?>