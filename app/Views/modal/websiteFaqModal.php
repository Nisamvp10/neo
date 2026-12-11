<!-- Website FAQ Add/Edit Modal -->
<div id="websiteFaqModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 wrapModal">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[92vh] overflow-y-auto">
    <div class="flex items-center justify-between p-5 border-b border-gray-200">
      <h2 class="text-xl font-bold text-gray-900 head">Add FAQ</h2>
      <button type="button" data-close="websiteFaqModal" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
        ✕
      </button>
    </div>

    <div class="p-6">
      <form id="websiteFaqForm" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="itmId" id="wfaq_edit_id" />

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Question *</label>
          <input type="text" name="question" id="wfaq_question" maxlength="350"
            class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="e.g., How long will it take to deliver my neon sign?">
          <div class="invalid-feedback" id="question_error"></div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Answer *</label>
          <textarea name="answer" id="wfaq_answer" rows="5" maxlength="5000"
            class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="Write a clear, helpful answer..."></textarea>
          <div class="invalid-feedback" id="answer_error"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
            <input type="number" min="0" name="sort_order" id="wfaq_sort_order" value="1"
              class="px-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <div class="invalid-feedback" id="sort_order_error"></div>
          </div>

          <div class="pt-4">
            <div class="form-check form-switch">
              <input class="form-check-input" type="checkbox" name="status" id="wfaq_status" value="1" checked>
              <label class="form-check-label font-medium text-sm" for="wfaq_status">Active (Visible on Website)</label>
            </div>
          </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
          <button type="button" data-close="websiteFaqModal" class="btn btn-light">Cancel</button>
          <button type="submit" id="wfaqSubmitBtn" class="btn btn-primary">Save FAQ</button>
        </div>
      </form>
    </div>
  </div>
</div>
