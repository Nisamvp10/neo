<!-- Banner Modal -->
<div id="productManageModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 wrapModal">
  <div class="bg-white rounded-lg shadow-xl w-full max-w-7xl max-h-[100vh] min-h-[80vh] overflow-scroll">
    <div class="flex items-center justify-between p-6 border-b border-gray-200">
      <h2 class="text-2xl font-bold text-gray-900 head"></h2>
      <button data-close="productManageModal" class="p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100 transition-colors">
        ✕
      </button>
    </div>
    <div class="p-6">
         <!-- Progress steps -->
    <div class="flex justify-center mb-6">
      <div class="flex items-center">
        <div id="step1circle" class="w-8 h-8 rounded-full bg-blue-600 text-white flex justify-center items-center">1</div>
        <div class="w-10 h-[2px] bg-blue-600"></div>
        <div id="step2circle" class="w-8 h-8 rounded-full bg-gray-300 text-gray-700 flex justify-center items-center ">2</div>
        <div class="w-10 h-[2px] bg-gray-300"></div>
        <div id="step3circle" class="w-8 h-8 rounded-full bg-gray-300 text-gray-700 flex justify-center items-center ">3</div>
         <div class="w-10 h-[2px] bg-gray-300"></div>
        <div id="step4circle" class="w-8 h-8 rounded-full bg-gray-300 text-gray-700 flex justify-center items-center">4</div>
      </div>
    </div>

        <form class="p-6 space-y-6" id="productManageForm" enctype="multipart/form-data" method="post"> 
             <?= csrf_field() ?>
              <input type="hidden" name="itmId" id="edit_id" />
               <div id="step1" class="step">
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                        <div >
                        <div class="form-group ">
                            <label class="block text-gray-700 font-semibold mb-2">Upload  Image</label>
                            <input type="hidden" name="selected_image" id="selected_image">
                                    <button type="button" id="openUploader" data-folder="products" class="bg-gray-100 border px-4 py-2 rounded hover:bg-gray-200 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                                        Choose Image
                                    </button>
                                    <div id="selectedPreview" class="mt-3 hidden">
                                        <img src="" id="previewImg" class="w-full max-h-60 object-contain border rounded ">
                                    </div>
                                    <input type="file" name="file" id="imageInput" class="hidden " accept="image/*">
                            </div>
                        </div>
                          

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1"> Title *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 mt-2 items-center pointer-events-none"><i class="bi bi-briefcase text-xl text-gray-400"></i></div>
                                <input type="text" name="title"  id="title" class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter Your Product Title">
                                <div class="invalid-feedback" id="title_error"></div>
                            </div>
                        </div>
                          <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 mt-2 items-center pointer-events-none"><i class="bi bi-diagram-3 text-xl text-gray-400"></i></div>
                                <select class="w-full px-3 !pl-10 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" name="category" id="category">
                                     <option value="">Choose Category</option>
                                <?php
                                if(!empty($categories)){
                                    foreach ($categories as $cate) {
                                    ?>
                                        <option value="<?=$cate['id'];?>"><?=$cate['category'];?></option>
                                    <?php
                                    }
                                }?>
                                </select>
                                <div class="invalid-feedback" id="type_error"></div>
                            </div>
                        </div>
                        
                          <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product  </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 mt-2 items-center pointer-events-none"><i class="bi bi-diagram-3 text-xl text-gray-400"></i></div>
                                <select class="w-full px-3 !pl-10 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" name="products" id="products">
                                     <option value="">Select Product</option>
                               
                                </select>
                                <div class="invalid-feedback" id="products_error"></div>
                            </div>
                        </div>


                         <!-- Product Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1 font-semibold mt-4 block">Product  Type</label>
                            <select id="product_type" name="type" class="w-full border p-3 rounded mt-2" id="product_type">
                                <option value="normal">Normal Product</option>
                                <option value="custom">Custom Product</option>
                            </select>
                        </div>

                        <!-- open -->
                          <!-- ================= NORMAL PRODUCT ================= -->
                            <div id="normal_section__">

                              <div class="section-card hidden">
                                <h2 class="text-xl font-semibold mb-3">Base Price</h2>
                                <input type="number" name="price" placeholder="Enter Price"
                                    class="w-full border p-3 rounded">
                            </div>

                                <!-- Sizes -->
                              <div class="section-card">
                                    <div class="flex items-center justify-between mb-5">
                                        <h2 class="text-xl font-semibold">Sizes</h2>
                                        <button type="button" id="addSizeNormal" class="btn-add">+ Add Size</button>
                                    </div>
                                    <div id="normalSizeContainer" class="mt-3 space-y-2"></div>
                                </div>

                                <!-- Add-ons -->
                                 <div class="section-card">
                                    <div class="flex items-center justify-between mb-5">
                                        <h2 class="title !mb-0">Add Ons</h2>
                                        <button type="button" id="addAddon" class="btn-add">+ Add Addon</button>
                                    </div>
                                    <div id="addonContainer" class="space-y-4"></div>
                                </div>


                                   <!-- COLORS -->
                                    <div class="section-card">
                                        <div class="flex items-center justify-between mb-5">
                                            <h2 class="title !mb-0">Colors</h2>
                                            <button type="button" id="addColor" class="btn-add">+ Add Color</button>
                                        </div>
                                        <div id="colorContainer" class="space-y-4"></div>
                                    </div>
                            </div>

                            <!-- ================= CUSTOM PRODUCT ================= -->
                            <div id="custom_section" style="display:none;">

                                <!-- Fonts -->
                                <div class="section-card">
                                    <div class="flex items-center justify-between mb-5">
                                        <h2 class="title !mb-0">Fonts Pricing</h2>
                                        <button type="button" type="button" id="addFont" class="btn-add">+ Add Font</button>
                                    </div>
                                    <div id="fontContainer" class="space-y-4"></div>
                                </div>

                              

                                   <!-- LIVE PREVIEW -->
                                    <div class="section-card">

                                        <h2 class="title">
                                            Live Preview
                                        </h2>

                                        <div class="grid grid-cols-3 md:grid-cols-3 gap-5 mb-5">

                                            <input type="text"
                                                id="preview_text"
                                                placeholder="Type text"
                                                class="border rounded-xl p-3">

                                            <select id="preview_font"
                                                class="border rounded-xl p-3">

                                            </select>

                                            <select id="preview_color"
                                                class="border rounded-xl p-3">

                                            </select>

                                        </div>

                                        <div class="preview-box">

                                            <canvas id="canvas"
                                                width="1200"
                                                height="300">
                                            </canvas>

                                        </div>

                                    </div>

                            </div>

                        <!-- close -->
                       
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Short Note *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 mt-2 items-center pointer-events-none"><i class="bi bi-pen text-xl text-gray-400"></i></div>
                                <textarea name="note" rows="3"  id="note" class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter Your Job Short Note...."></textarea>
                                <div class="invalid-feedback" id="note_error"></div>
                            </div>
                        </div>

                        <div>
                            <div class="form-group ">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Full Description</label>
                                <textarea id="description" rows="3" name="description" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter Full Product Description...."></textarea>
                                <div class="invalid-feedback" id="description_error"></div>
                            </div>
                        </div>

                        <div>
                            <div class="form-group">
                                <label for="features_benefits" class="block text-sm font-medium text-gray-700 mb-2">Features &amp; Benefits (Rich Text)</label>
                                <textarea id="features_benefits" rows="3" name="features_benefits" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="List product-specific features, highlights, and what is in the box..."></textarea>
                            </div>
                        </div>

                        <div class="bg-card rounded-xl border border-border p-6 space-y-6 mb-2">
                            <input type="hidden" name="offer_section_loaded" id="offer_section_loaded" value="1">
                            <input type="hidden" name="compare_price" id="compare_at_price" value="0">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <h3 class="text-lg font-medium mb-0">Pricing, Offer &amp; Inventory</h3>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="offer_enabled" name="offer_enabled" value="1">
                                    <label class="form-check-label text-sm fw-semibold" for="offer_enabled">Enable Product Offer</label>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div class="space-y-2">
                                    <label class="text-sm font-medium leading-none" for="price">Regular Price (&#8377;) * [AVG : <span id="avgAmt"></span>]</label>
                                    <div class="relative"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground">&#8377;</span>
                                        <input type="number" class="flex h-10 w-full rounded-md border border-input bg-background px-4 py-2 text-base md:text-sm pl-7"
                                        id="price" name="price" step="0.01" min="0" value="0">
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-medium leading-none" for="sku">SKU</label>
                                    <input class="flex h-10 w-full rounded-md border border-input bg-background px-4 py-2 text-base md:text-sm"
                                    id="sku" placeholder="SKU-001" value="" readonly>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-medium leading-none" for="stock_quantity">Stock Quantity *</label>
                                    <input type="number" class="flex h-10 w-full rounded-md border border-input bg-background px-4 py-2 text-base md:text-sm"
                                    id="stock_quantity" min="0" value="0" readonly>
                                </div>
                            </div>

                            <!-- Dedicated Product Offer Controls -->
                            <div id="productOfferFields" class="hidden border border-teal-200 rounded-xl p-4 bg-gray-50 space-y-4">
                                <div class="grid gap-4 sm:grid-cols-4">
                                    <div>
                                        <label class="text-xs fw-semibold text-gray-700 mb-1 block" for="offer_type">Offer Type</label>
                                        <select name="offer_type" id="offer_type" class="w-full h-10 border rounded-lg px-3 bg-white text-sm">
                                            <option value="fixed">Fixed Offer Price (&#8377;)</option>
                                            <option value="percentage">Percentage Discount (%)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="text-xs fw-semibold text-gray-700 mb-1 block" for="offer_value" id="offerValueLabel">Fixed Offer Price (&#8377;)</label>
                                        <input type="number" step="0.01" min="0" name="offer_value" id="offer_value" class="w-full h-10 border rounded-lg px-3 bg-white text-sm" placeholder="e.g. 1150">
                                        <div class="invalid-feedback" id="offer_value_error"></div>
                                    </div>
                                    <div>
                                        <label class="text-xs fw-semibold text-gray-700 mb-1 block" for="offer_start_date">Offer Start Date (Optional)</label>
                                        <input type="date" name="offer_start_date" id="offer_start_date" class="w-full h-10 border rounded-lg px-3 bg-white text-sm">
                                    </div>
                                    <div>
                                        <label class="text-xs fw-semibold text-gray-700 mb-1 block" for="offer_end_date">Offer End Date (Optional)</label>
                                        <input type="date" name="offer_end_date" id="offer_end_date" class="w-full h-10 border rounded-lg px-3 bg-white text-sm">
                                    </div>
                                </div>

                                <div class="grid gap-3 sm:grid-cols-3 pt-2">
                                    <div class="p-3 bg-white border rounded-lg">
                                        <div class="text-xs text-gray-500">Calculated Offer Price</div>
                                        <div class="text-base fw-bold text-gray-900" id="calcOfferPrice">&#8377;0.00</div>
                                    </div>
                                    <div class="p-3 bg-white border rounded-lg">
                                        <div class="text-xs text-gray-500">Discount Percentage</div>
                                        <div class="text-base fw-bold text-success" id="calcDiscountPct">0%</div>
                                    </div>
                                    <div class="p-3 bg-white border rounded-lg">
                                        <div class="text-xs text-gray-500">Final Selling Price</div>
                                        <div class="text-base fw-bold text-primary" id="calcFinalPrice">&#8377;0.00</div>
                                    </div>
                                </div>
                                <div id="productOfferWarn" class="text-danger text-xs fw-semibold hidden"></div>
                            </div>
                        </div>

                        <!-- Dynamic Product Variants (Optional per Product) -->
                        <div class="section-card">
                            <input type="hidden" name="variants_section_loaded" id="variants_section_loaded" value="1">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <h2 class="title !mb-1">Product Variants (Optional)</h2>
                                    <p class="text-xs text-gray-500 mb-0">Add custom variants (e.g. Basic/Standard/Premium or Small/Medium/Large) with independent prices and offers, or leave empty if this product has no variants.</p>
                                </div>
                                <button type="button" id="addDynamicVariantBtn" class="btn-add shrink-0">+ Add Variant</button>
                            </div>
                            <div id="dynamicVariantContainer" class="space-y-4"></div>
                        </div>

                        <!-- Dynamic Product Specifications -->
                        <div class="section-card">
                            <input type="hidden" name="specs_section_loaded" id="specs_section_loaded" value="1">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <h2 class="title !mb-1">Product Specifications</h2>
                                    <p class="text-xs text-gray-500 mb-0">Add product-specific attributes (e.g. Material: Acrylic, Power: LED, Warranty: 1 Year).</p>
                                </div>
                                <button type="button" id="addSpecBtn" class="btn-add shrink-0">+ Add Specification</button>
                            </div>
                            <div id="dynamicSpecsContainer" class="space-y-2"></div>
                        </div>

                        <!-- Dynamic Product Installation (Optional Yes/No) -->
                        <div class="section-card">
                            <input type="hidden" name="installation_section_loaded" id="installation_section_loaded" value="1">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h2 class="title !mb-1">Installation Information (Optional)</h2>
                                    <p class="text-xs text-gray-500 mb-0">Enable only for products that require installation guides, media, or charges.</p>
                                </div>
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="installation_required" name="installation_required" value="1">
                                    <label class="form-check-label fw-semibold text-sm" for="installation_required">Installation Required (Yes / No)</label>
                                </div>
                            </div>

                            <div id="installationFieldsWrap" class="hidden space-y-4 pt-3 border-t border-gray-200">
                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Installation Title *</label>
                                        <input type="text" name="installation_title" id="installation_title" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="e.g., Wall Mounting & Plug-and-Play Guide">
                                        <div class="invalid-feedback" id="installation_title_error"></div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Installation Charges (&#8377; Optional)</label>
                                        <input type="number" step="0.01" min="0" name="installation_charges" id="installation_charges" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="0 for free / optional">
                                        <div class="invalid-feedback" id="installation_charges_error"></div>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Installation Description</label>
                                    <textarea name="installation_description" id="installation_description" rows="2" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Short summary of installation process..."></textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Installation Instructions</label>
                                    <textarea name="installation_instructions" id="installation_instructions" rows="4" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="Step-by-step instructions..."></textarea>
                                </div>

                                <div class="grid gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Installation Video URL (Optional)</label>
                                        <input type="url" name="installation_video_url" id="installation_video_url" class="w-full border rounded-lg px-3 py-2 text-sm" placeholder="https://www.youtube.com/watch?v=...">
                                        <div class="invalid-feedback" id="installation_video_url_error"></div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Installation Images</label>
                                        <input type="file" name="installation_images[]" id="installation_images_input" multiple accept="image/*" class="w-full border rounded-lg p-2 text-sm">
                                        <div id="installationImagesPreview" class="mt-2 flex flex-wrap gap-2"></div>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>

                    <!--  -->
                    <div class="bg-card rounded-xl p-6 space-y-6 border border-border mt-2">
                        <div class="grid gap-4 sm:grid-cols-4">
                              <div class="space-y-2">
                                 <div class=" border border-border p-2 rounded-xl"> 
                                        <h4 class="text-lg font-medium">Product Status</h4>
                                        <p class="text-sm text-muted-foreground">Active products are visible in your store</p>
                                        <label class="form-check form-switch mt-2">
                                            <input class="form-check-input" id="status" type="checkbox" name="status" >
                                        </label>
                                  </div>
                            </div>
                            <!--  -->
                            <div class="space-y-2">
                                <div class=" border border-border p-2 rounded-xl">
                                    <h4 class="text-lg font-medium">Premium Product</h4>
                                    <p class="text-sm text-muted-foreground">Active products are visible in your Premium List</p>
                                    <label class="form-check form-switch mt-2">
                                        <input class="form-check-input" id="premium" type="checkbox" name="premium" >
                                    </label>
                                </div>
                            </div>
                            <!--  -->
                             <!--  -->
                            <div class="space-y-2">
                                <div class=" border border-border p-2 rounded-xl">
                                    <h4 class="text-lg font-medium">Featured product</h4>
                                    <p class="text-sm text-muted-foreground">Active products are visible in your Featured List</p>
                                    <label class="form-check form-switch mt-2">
                                        <input class="form-check-input" id="featured" type="checkbox" name="featured" >
                                    </label>
                                </div>
                            </div>
                            <!--  -->
                            <!--  -->
                             <div class="space-y-2">
                                <div class=" border border-border p-2 rounded-xl">
                                    <h4 class="text-lg font-medium">Latest Product</h4>
                                    <p class="text-sm text-muted-foreground">Active products are visible in your Latest List</p>
                                    <label class="form-check form-switch mt-2">
                                        <input class="form-check-input" id="latest" type="checkbox" name="latest" >
                                    </label>
                                </div>
                            </div>
                            <!--  -->
                        </div>
                    </div>
                    <!--  -->
                    <div class="flex justify-end mt-2">
                        <button type="button" class="bg-blue-600 text-white px-4 py-2 rounded" onclick="nextStep(2)">Next</button>
                    </div>
                </div> <!-- close set 1 -->
             <!-- Step 2 -->
                <div id="step2" class="step hidden">
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                          <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 mt-2 items-center pointer-events-none"><i class="bi bi-briefcase text-xl text-gray-400"></i></div>
                                <input type="text" name="pointtitle"  id="pointtitle" class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Enter Title">
                                <div class="invalid-feedback" id="pointtitle_error"></div>
                            </div>
                        </div>
                        <div id="productWrapper">
                       
                        
                              <div class="border border-gray-200 rounded-lg p-4  mt-2 ">
                                <div>
                                    <label class="block mb-2 text-sm font-semibold">Highlight Points</label>
                                    <div id="points">
                                        <div>
                                            <input type="text" name="points[]" class="w-full border p-2 rounded mb-2" placeholder="Highlight point 1">
                                            <div class="invalid-feedback" id="points_error"></div>
                                        </div>
                                        <div>
                                            <textarea name="remark[]" class="w-full border p-2 rounded mb-2" placeholder="Description"></textarea>
                                        <div class="invalid-feedback" id="remark_error"></div>
                                        </div>
                                    </div>
                                    <button type="button" onclick="addPoint()" class="text-blue-600 text-sm mb-4">+ Add Point</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-between mt-3">
                        <button type="button" class="border px-4 py-2 rounded" onclick="prevStep(1)">Previous</button>
                        <button type="button" class="bg-blue-600 text-white px-4 py-2 rounded" onclick="nextStep(3)">Next</button>
                    </div>
                </div>
                <div id="step3" class="step hidden ">
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                     <div>
                        <div class="form-group">
                            <label class="block text-gray-700 font-semibold mb-2">Upload Veriant Images</label>
                            <input type="hidden" name="selected_images[]" id="selected_images">
                            <button type="button" id="openultiUploader" data-folder="products" class="bg-gray-100 border px-4 py-2 rounded hover:bg-gray-200 w-full">
                                Choose Images
                            </button>
                            <div id="selectedMultiPreview" class="mt-3 grid grid-cols-7 gap-2"></div>
                            <input type="file" name="media[]" id="mediaImageInput" class="hidden" accept="image/jpeg, image/jpg,image/png,image/webp,image/svg" multiple>

                            </div>
                        </div>
                        </div> 
                         <div class="flex justify-between mt-3">
                            <button type="button" class="border px-4 py-2 rounded" onclick="prevStep(2)">Previous</button>
                            <button type="button" class="bg-blue-600 text-white px-4 py-2 rounded" onclick="nextStep(4)">Next</button>
                        </div>                

                        
                    </div>
                     <div id="step4" class="step hidden">
                    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
                        <h3>SEO </h3>
                          <div class="">
                           <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title </label>
                           <div class="relative">
                               <div class="absolute inset-y-0 left-0 pl-3 mt-2 items-center pointer-events-none"><i class="bi bi-briefcase text-xl text-gray-400"></i></div>
                               <input type="text" name="meta_title"  id="meta_title" class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Meta Title">
                               <div class="invalid-feedback" id="meta_title_error"></div>
                           </div>
                        </div>
                        <div>
                           <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                           <div class="relative">
                               <div class="absolute inset-y-0 left-0 pl-3 mt-2 items-center pointer-events-none"><i class="bi bi-briefcase text-xl text-gray-400"></i></div>
                               <textarea name="meta_description" class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="meta_description" rows="2" placeholder="Enter SEO Meta Description"></textarea>
                               <div class="invalid-feedback" id="meta_description_error"></div>
                           </div>
                        </div>
                        <div>
                           <label class="block text-sm font-medium text-gray-700 mb-1">Meta Keywords</label>
                           <div class="relative">
                               <div class="absolute inset-y-0 left-0 pl-3 mt-2 items-center pointer-events-none"><i class="bi bi-tags text-xl text-gray-400"></i></div>
                               <input type="text" name="seo_keywords" class="pl-10 pr-3 py-2 w-full border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="meta_keywords" placeholder="neon signs, custom led sign, wall neon">
                               <div class="invalid-feedback" id="seo_keywords_error"></div>
                           </div>
                        </div>
                        

                    </div>
                    <div class="flex justify-end space-x-4 pt-6 gap-3 border-t border-gray-200">
                            <button type="button" class="border px-4 py-2 rounded" onclick="prevStep(3)">Previous</button>
                            <button type="button" data-close="serviceModal" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors !rounded-md">Cancel</button>
                            <button type="submit" id="submitBtn" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors !rounded-md">Save</button>
                    </div>
                </div>
                </div>
        </form>
    </div>
  </div>
</div>


