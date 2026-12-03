<!-- Exit Intent Pop-up Modal -->
<div id="exitPopupModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 wrapModal">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[95vh] overflow-y-auto">
    <div class="flex items-center justify-between p-6 border-b border-gray-200">
      <h2 class="text-2xl font-bold text-gray-900 head">Add Exit Intent Pop-up</h2>
      <button type="button" data-close="exitPopupModal" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
        ✕
      </button>
    </div>

    <div class="p-6">
      <form class="space-y-6" id="exitPopupForm" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="itmId" id="exit_edit_id" />
        <input type="hidden" name="selected_image" id="exit_selected_image" />
        <input type="hidden" name="clear_image" id="exit_clear_image" value="0" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Left Column: Content -->
          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Pop-up Title *</label>
              <input type="text" name="title" id="exit_title" class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., Wait! Don't Leave Without Your 10% OFF">
              <div class="invalid-feedback" id="title_error"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Highlight Words</label>
                <input type="text" name="highlight_text" id="exit_highlight_text" class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., 10% OFF">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Badge Text</label>
                <input type="text" name="badge_text" id="exit_badge_text" class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., EXCLUSIVE OFFER">
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
              <textarea name="description" id="exit_description" rows="3" class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Short compelling message for visitors..."></textarea>
              <div class="invalid-feedback" id="description_error"></div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Coupon Code</label>
                <input type="text" name="coupon_code" id="exit_coupon_code" class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 uppercase" placeholder="e.g., NEON10">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pick Existing Coupon</label>
                <select id="exit_coupon_picker" class="px-3 py-2 w-full border border-gray-300 rounded-lg bg-white">
                  <option value="">-- Optional --</option>
                  <?php if (!empty($coupons)): ?>
                    <?php foreach ($coupons as $c): ?>
                      <option value="<?= esc($c['coupencode']) ?>">
                        <?= esc($c['coupencode']) ?> (<?= $c['discount_type'] == 1 ? 'Rs ' . $c['discount'] : $c['discount'] . '%' ?> OFF)
                      </option>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </select>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">CTA Button Text</label>
                <input type="text" name="cta_text" id="exit_cta_text" class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., Customize Your Neon">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">CTA Redirect URL</label>
                <input type="text" name="cta_url" id="exit_cta_url" class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., collections/customize">
              </div>
            </div>
          </div>

          <!-- Right Column: Visual & Trigger Rules -->
          <div class="space-y-4">
            <div class="form-group">
              <label class="block text-sm font-medium text-gray-700 mb-1">Promo Image (Optional)</label>
              <div class="flex gap-2">
                <button type="button" id="exitOpenUploader" class="bg-gray-100 border px-4 py-2 rounded-lg hover:bg-gray-200 flex-1 text-sm text-gray-700">
                  <i class="bi bi-image me-1"></i> Choose / Upload Image
                </button>
                <button type="button" id="exitClearImgBtn" class="hidden bg-red-50 border border-red-200 text-red-600 px-3 py-2 rounded-lg hover:bg-red-100 text-sm">
                  Clear
                </button>
              </div>
              <div id="exitSelectedPreview" class="mt-3 hidden">
                <img src="" id="exitPreviewImg" class="w-full max-h-40 object-contain border rounded-lg bg-gray-50 p-1">
              </div>
              <input type="file" name="file" id="exitImageInput" class="hidden" accept="image/*">
            </div>

            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 space-y-3">
              <h5 class="text-sm font-bold text-gray-800 mb-2">Display & Trigger Rules</h5>

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="block text-xs font-medium text-gray-700 mb-1">Show On Pages</label>
                  <select name="show_on" id="exit_show_on" class="px-3 py-2 w-full border border-gray-300 rounded-lg bg-white text-sm">
                    <option value="exclude_checkout">All Except Cart/Checkout</option>
                    <option value="all">All Frontend Pages</option>
                    <option value="home_only">Home Page Only</option>
                  </select>
                </div>
                <div>
                  <label class="block text-xs font-medium text-gray-700 mb-1">Cooldown (Days)</label>
                  <input type="number" min="0" name="cooldown_days" id="exit_cooldown_days" value="1" class="px-3 py-2 w-full border border-gray-300 rounded-lg text-sm" title="0 = Once per browser session">
                  <span class="text-xs text-gray-500">0 = once per session</span>
                </div>
              </div>

              <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Fallback Inactivity / Mobile Timer (Seconds)</label>
                <input type="number" min="0" name="inactivity_seconds" id="exit_inactivity_seconds" value="0" class="px-3 py-2 w-full border border-gray-300 rounded-lg text-sm" placeholder="0 to disable">
                <span class="text-xs text-gray-500">0 = Trigger on exit intent only. Set e.g. 25 to also show after 25s inactivity or mobile scroll-up.</span>
              </div>

              <div class="space-y-2 pt-2">
                <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                  <input type="checkbox" name="collect_email" id="exit_collect_email" value="1" checked class="rounded border-gray-300 text-blue-600">
                  <span>Collect Email / Phone before revealing coupon</span>
                </label>

                <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                  <input type="checkbox" name="trigger_mouse_leave" id="exit_trigger_mouse_leave" value="1" checked class="rounded border-gray-300 text-blue-600">
                  <span>Trigger when cursor moves toward browser close/tab bar</span>
                </label>

                <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                  <input type="checkbox" name="is_active" id="exit_is_active" value="1" checked class="rounded border-gray-300 text-blue-600">
                  <span class="fw-semibold text-success">Active (Live on Website)</span>
                </label>
              </div>
            </div>
          </div>
        </div>

        <div class="flex justify-end space-x-4 pt-4 gap-3 border-t border-gray-200">
          <button type="button" data-close="exitPopupModal" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors !rounded-md">Cancel</button>
          <button type="submit" id="exitSubmitBtn" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors !rounded-md">Save Pop-up</button>
        </div>
      </form>
    </div>
  </div>
</div>
