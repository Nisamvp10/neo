<!-- Add / Edit Font Modal -->
<div id="fontModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 wrapModal">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[92vh] overflow-y-auto">
    <div class="flex items-center justify-between p-5 border-b border-gray-200">
      <h2 class="text-xl font-bold text-gray-900 head">Upload New Font</h2>
      <button type="button" data-close="fontModal" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
        ✕
      </button>
    </div>

    <div class="p-6">
      <form id="fontManageForm" enctype="multipart/form-data" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="itmId" id="font_edit_id" />

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1" for="font_name_input">Font Name *</label>
          <input type="text" name="font_name" id="font_name_input" maxlength="120"
            class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="e.g., Neon Script, Cyber Glow">
          <div class="invalid-feedback" id="font_name_error"></div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1" for="font_file_input">Font File (.ttf, .otf, .woff, .woff2, .eot) <span id="fontFileRequiredStar">*</span></label>
          <input type="file" name="font_file" id="font_file_input"
            accept=".ttf,.otf,.woff,.woff2,.eot"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50">
          <div class="invalid-feedback" id="font_file_error"></div>
          <p class="text-xs text-gray-500 mt-1" id="currentFontFileInfo">Max 10MB. Uploaded fonts immediately become available in Product Management for customized products.</p>
        </div>

        <!-- Live Typography Preview Box -->
        <div class="rounded-xl p-4 text-center" style="background: #05080d; border: 1px solid #334155;">
          <div class="text-xs text-gray-400 mb-2">Live Neon Typography Preview</div>
          <div id="fontModalLivePreview" style="font-size: 32px; color: #1CE8E8; text-shadow: 0 0 14px rgba(28,232,232,0.55); min-height: 46px;">
            Neon Stories Glow
          </div>
        </div>

        <div class="form-check form-switch pt-2">
          <input class="form-check-input" type="checkbox" name="status" id="font_status_input" value="1" checked>
          <label class="form-check-label font-medium text-sm" for="font_status_input">Active (Available in Product Management)</label>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
          <button type="button" data-close="fontModal" class="btn btn-light">Cancel</button>
          <button type="submit" id="fontSubmitBtn" class="btn btn-primary">Save Font</button>
        </div>
      </form>
    </div>
  </div>
</div>
