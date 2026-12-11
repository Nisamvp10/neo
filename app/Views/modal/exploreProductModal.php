<!-- Explore Product Card Modal -->
<div id="exploreProductModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 wrapModal">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[95vh] overflow-y-auto">
    <div class="flex items-center justify-between p-6 border-b border-gray-200">
      <h2 class="text-2xl font-bold text-gray-900 head">Add Explore Category Card</h2>
      <button type="button" data-close="exploreProductModal" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
        ✕
      </button>
    </div>

    <div class="p-6">
      <form class="space-y-6" id="exploreProductForm" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="itmId" id="explore_edit_id" />
        <input type="hidden" name="selected_image" id="explore_selected_image" />
        <input type="hidden" name="clear_image" id="explore_clear_image" value="0" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Left Column: Content & Link Configuration -->
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Category Title *</label>
              <input type="text" name="title" id="explore_title" maxlength="150"
                class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="e.g., Neon Signs">
              <div class="invalid-feedback" id="title_error"></div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Short Description</label>
              <textarea name="short_description" id="explore_short_description" rows="3" maxlength="500"
                class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="Concise description displayed under the card title..."></textarea>
              <div class="invalid-feedback" id="short_description_error"></div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Link Type *</label>
              <select name="link_type" id="explore_link_type" class="px-3 py-2 w-full border border-gray-300 rounded-lg bg-white">
                <option value="category">Existing Category Page</option>
                <option value="product">Existing Product Page</option>
                <option value="custom" selected>Custom URL / Path</option>
              </select>
            </div>

            <!-- Category Selector -->
            <div id="exploreCategoryPickerWrap" class="hidden">
              <label class="block text-sm font-medium text-gray-700 mb-1">Select Category *</label>
              <select name="category_target_id" id="explore_category_target_id" class="px-3 py-2 w-full border border-gray-300 rounded-lg bg-white">
                <option value="">-- Choose a Category --</option>
                <?php if (!empty($categories)): ?>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['id'] ?>" data-slug="<?= esc($cat['slug']) ?>">
                      <?= esc($cat['category']) ?> (/collections/<?= esc($cat['slug']) ?>)
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
              <div class="invalid-feedback" id="category_target_id_error"></div>
            </div>

            <!-- Product Selector -->
            <div id="exploreProductPickerWrap" class="hidden">
              <label class="block text-sm font-medium text-gray-700 mb-1">Select Product *</label>
              <select name="product_target_id" id="explore_product_target_id" class="px-3 py-2 w-full border border-gray-300 rounded-lg bg-white">
                <option value="">-- Choose a Product --</option>
                <?php if (!empty($products)): ?>
                  <?php foreach ($products as $prod): ?>
                    <option value="<?= (int) $prod['id'] ?>" data-slug="<?= esc($prod['slug']) ?>">
                      <?= esc($prod['product_title']) ?> (/product-details/<?= esc($prod['slug']) ?>)
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
              <div class="invalid-feedback" id="product_target_id_error"></div>
            </div>

            <!-- Destination URL -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Destination Link *</label>
              <input type="text" name="destination_link" id="explore_destination_link" maxlength="500"
                class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="e.g., collections/customize or https://...">
              <div class="invalid-feedback" id="destination_link_error"></div>
              <p class="text-xs text-gray-500 mt-1">Relative site path (e.g. <code>products</code>, <code>collections/customize</code>) or full <code>https://</code> URL.</p>
            </div>
          </div>

          <!-- Right Column: Image, Alt Text, Sort Order & Status -->
          <div class="space-y-4">
            <div class="form-group">
              <label class="block text-sm font-medium text-gray-700 mb-1">Category Image *</label>
              <div class="flex gap-2">
                <button type="button" id="exploreUploadBtn" class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-upload me-1"></i> Upload From Device
                </button>
                <button type="button" id="exploreGalleryBtn" class="btn btn-outline-secondary btn-sm">
                  <i class="bi bi-images me-1"></i> Pick Uploaded
                </button>
                <button type="button" id="exploreClearImgBtn" class="btn btn-outline-danger btn-sm hidden">
                  Remove
                </button>
              </div>
              <input type="file" name="image" id="exploreImageInput" class="hidden" accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml">
              <div class="invalid-feedback" id="image_error"></div>
              <p class="text-xs text-gray-500 mt-1">Recommended rectangular landscape/square ratio (e.g. 800×640px, JPG/PNG/WEBP, max 5MB).</p>

              <div id="exploreSelectedPreview" class="mt-3 hidden">
                <div class="relative inline-block border rounded-lg p-2 bg-gray-50">
                  <img id="explorePreviewImg" src="" alt="Category Image Preview" class="w-48 h-36 object-cover rounded">
                </div>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Image Alt Text</label>
              <input type="text" name="image_alt" id="explore_image_alt" maxlength="200"
                class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                placeholder="Descriptive alt text for accessibility & SEO">
              <div class="invalid-feedback" id="image_alt_error"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Display Order</label>
                <input type="number" min="0" name="sort_order" id="explore_sort_order" value="1"
                  class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <div class="invalid-feedback" id="sort_order_error"></div>
              </div>
              <div class="flex items-end pb-2">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="is_active" id="explore_is_active" value="1" checked>
                  <label class="form-check-label font-medium text-sm" for="explore_is_active">Active on Homepage</label>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
          <button type="button" data-close="exploreProductModal" class="btn btn-light">Cancel</button>
          <button type="submit" id="exploreSubmitBtn" class="btn btn-primary">Save Category Card</button>
        </div>
      </form>
    </div>
  </div>
</div>
