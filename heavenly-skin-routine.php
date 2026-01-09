<?php
/**
 * Plugin Name: Heavenly – Skin Routine Recommender
 * Description: Recommends a skincare routine based on skin type and concern.
 * Version: 1.0
 * Author: Heavenly
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
  exit;
}

// Shortcode to display the skin routine form and results
add_shortcode('skin_routine', function () {
  // Initialize output variable
  $output = '';

  // Handle form submission
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['skin_type'])) {

    // Sanitize inputs
    $skin_type = sanitize_text_field($_POST['skin_type']);
    $concern   = sanitize_text_field($_POST['concern']);

    // Generate routine based on skin type and concern
    $output .= '<div class="skin-routine-result">';
    $output .= '<h3>Your recommended routine</h3>';

    // Recommendation logic
    if ($skin_type === 'dry') {
      $output .= '<p><strong>Skin type:</strong> Dry</p>';
      $output .= '<p>Use a gentle cleanser, a hydrating serum and a rich moisturizer.</p>';
    } elseif ($skin_type === 'oily') {
      $output .= '<p><strong>Skin type:</strong> Oily</p>';
      $output .= '<p>Use a foaming cleanser, lightweight serum and oil-free moisturizer.</p>';
    } elseif ($skin_type === 'sensitive') {
      $output .= '<p><strong>Skin type:</strong> Sensitive</p>';
      $output .= '<p>Use fragrance-free products and calming ingredients.</p>';
    } else {
      $output .= '<p><strong>Skin type:</strong> Normal</p>';
      $output .= '<p>Maintain balance with a simple daily routine.</p>';
    }

    // Show concern if provided
    if ($concern) {
      $output .= '<p><strong>Main concern:</strong> ' . esc_html($concern) . '</p>';
    }

    /**
     * Find the page that uses the Products template, regardless of page slug (products, shop-all, etc.)
     */
    $products_page_id = null;

    $pages = get_pages([
      'meta_key'   => '_wp_page_template',
      'meta_value' => 'page-products.php'
    ]);

    // If found, get the first page ID
    if (!empty($pages)) {
      $products_page_id = $pages[0]->ID;
    }

    // Link to products page with skin type as query parameter
    if ($products_page_id) {
      $url = add_query_arg(
        [
          'cat' => 'recommended-' . $skin_type
        ],
        get_permalink($products_page_id)
      );

      // Output the link
      $output .= '<p><a class="btn" href="' . esc_url($url) . '">View recommended products</a></p>';
    } else {
      $output .= '<p>Products page not found.</p>';
    }

    $output .= '</div>';
  }

  // Form
  $output .= '
    <form method="post" class="skin-routine-form">
      <div class="form-group">
        <label for="skin_type">Skin type</label>
        <select name="skin_type" id="skin_type" required>
          <option value="">Select</option>
          <option value="dry">Dry</option>
          <option value="oily">Oily</option>
          <option value="sensitive">Sensitive</option>
          <option value="normal">Normal</option>
        </select>
      </div>

      <div class="form-group">
        <label for="concern">Main concern</label>
        <select name="concern" id="concern">
          <option value="">Select</option>
          <option value="acne">Acne</option>
          <option value="dryness">Dryness</option>
          <option value="aging">Aging</option>
        </select>
      </div>

      <button type="submit" class="btn">Get routine</button>
    </form>
  ';

  return $output;
});
