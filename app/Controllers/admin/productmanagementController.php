<?php
namespace App\Controllers\admin;
use CodeIgniter\Controller;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\ProductManageModel;
use App\Controllers\UploadImages;
use App\Models\ProductvariantImagesModel;
use App\Models\SizechartModel;
use App\Models\ProductaddonModel;
use App\Models\ColoursModel;
use App\Models\FontsModel;
use App\Models\ProductcustomizationModel;
use App\Models\ProductVariantModel;
use App\Models\ProductInstallationModel;
use App\Models\ProductSpecificationModel;
use App\Libraries\ProductOfferPricing;
class ProductmanagementController extends Controller
{
    protected $categoryModel;
    protected $productModel;
    protected $productManageModel;
    protected $imgUploader;
    protected $productvariantImagesModel;
    protected $sizeChartModel;
    protected $productaddonModel;
    protected $productColorModel;
    protected $fontModel;
    protected $productcustomizationModel;
    protected $productVariantModel;
    protected $productInstallationModel;
    protected $productSpecificationModel;
    function __construct() {
        ProductOfferPricing::ensureColumns();
        $this->imgUploader = new UploadImages();
        $this->categoryModel = new CategoryModel();
        $this->productModel = new ProductModel();
        $this->productManageModel = new ProductManageModel();
        $this->productvariantImagesModel = new ProductvariantImagesModel();
        $this->sizeChartModel = new SizechartModel();
        $this->productaddonModel = new ProductaddonModel();
        $this->productColorModel = new ColoursModel();
        $this->fontModel = new FontsModel();
        $this->productcustomizationModel = new ProductcustomizationModel();
        $this->productVariantModel = new ProductVariantModel();
        $this->productInstallationModel = new ProductInstallationModel();
        $this->productSpecificationModel = new ProductSpecificationModel();
    }
    public function index()
    {
       $page = (haspermission('','product_management')) ? ucwords(getappdata('product_management')) : lang('Custom.permissiondenied');
       $route = (haspermission('','product_management')) ? 'admin/productmanagement/index' : 'admin/pages-error-404';
       $categories = $this->categoryModel->where('is_active',1)->findAll();
       $fonts = $this->fontModel->getActiveFonts();
       //$products = 
       return view($route,compact('page','categories','fonts'));
    }

    public function getProductBycategory($id=false) {
        $validStatus = false;
        $validMsg    = '';
        $validResult = '';

        if(!$this->request->isAJAX()) {
            $validMsg = lang('Custom.invalidRequest');
        }
        if(!haspermission('','product_management')) {
             $validMsg = lang('Custom.permissiondenied');
        }else{
            
           $products = $this->productModel->select('id,product_name')->where('category_id', $id)->where('current_stock >', 0)->where('status', 1)->findAll();

            if($products) {
                $validStatus = true;
                $validResult = $products;

            }
        }
        return $this->response->setJson([
            'success' => $validStatus,
            'message' => $validMsg,
            'products' => $validResult
        ]);
    }

    public function list() {
        $validMsg = '';
        $status = false;
        if(!hasPermission('','product_management')) {
            $validMsg = $message = lang('Custom.permissionDenied');
        }
        if(!$this->request->isAJAX()) {
          $validMsg = $message = lang('Custom.invalidRequest');
        }
        $status = false;
        $result ='';
        $search = $this->request->getPost('search');
        $filter = $this->request->getPost('filter');
        $data   = $this->productManageModel->getData($search,$filter);
        //echo  $this->productManageModel->getLastQuery();
        if($data) {

            foreach($data as &$key) {
                $rawProductId = (int) $key['id'];
                $key['id'] = encryptor($rawProductId);
                $key['image'] = validImg($key['product_image']);

                $firstVariant = $this->productVariantModel->where(['product_id' => $rawProductId, 'status' => 1])
                    ->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->first();
                $pricing = $firstVariant
                    ? ProductOfferPricing::evaluate($firstVariant)
                    : ProductOfferPricing::evaluate($key);

                $key['compare_price'] = $pricing['has_active_offer']
                    ? ('<del>' . money_format_custom($pricing['regular_price']) . '</del> <span class="badge bg-success ms-1">-' . rtrim(rtrim(number_format($pricing['discount_percentage'], 2), '0'), '.') . '%</span>')
                    : '-';
                $key['price'] = money_format_custom($pricing['selling_price']);
            }
            $status = true;
            $validMsg = '';
            $result = $data;
        }
        return $this->response->setJSON(['success' => $status , 'result' => $result,'message' => $validMsg]);

    }

    function productPurchaseDetail($id = false)
    {
        $validStatus = false;
        $validMsg    = '';
        $validResult = [];

        if (!$this->request->isAJAX()) {
            $validMsg = lang('Custom.invalidRequest');
        } elseif (!haspermission('', 'product_management')) {
            $validMsg = lang('Custom.permissiondenied');
        } else {

            $products = $this->productModel->getPurchaseDetail($id); 

            if (!empty($products)) {

                $totalAmount   = 0;
                $totalQuantity = 0;
                $sku           = '';

                foreach ($products as $item) {
                    $totalAmount   += ($item->price * $item->quantity);
                    $totalQuantity += $item->quantity;
                    $sku            = $item->sku;
                }

                $averagePrice = $totalQuantity > 0 ? round($totalAmount / $totalQuantity, 2) : 0;

                $validStatus = true;
                $validResult = [
                    'product_id'     => $id,
                    'total_quantity' => $totalQuantity,
                    'total_amount'   => $totalAmount,
                    'average_price'  => $averagePrice,
                    'sku'            => $sku
                ];
            }
        }

        return $this->response->setJSON([
            'success'  => $validStatus,
            'message'  => $validMsg,
            'products' => $validResult
        ]);
    }

    public function save() {

       
        if(!$this->request->isAJAX()){
            return $this->response->setJSON(['success' => false,'message' => lang('Custom.invalidRequest')]);
        }
        if(!haspermission('','create_product_management')) {
            return $this->response->setJSON(['success' => false,'message' => lang('Custom.permissiondenied')]);
        }
        $message = '';
        $validStatus = false;
        $rules = [
            'title'         => 'required|min_length[3]|max_length[255]',
            'category'      => 'required|is_natural_no_zero',
            'note'          => 'required|min_length[2]|max_length[2000]',
            'products'      => 'required|is_natural_no_zero',
            'price'         => 'required|numeric|greater_than_equal_to[0]',
            'compare_price' => 'permit_empty|numeric|greater_than_equal_to[0]',
        ];
        if (!$this->validate($rules)) {
            return $this->response->setJSON(['success' => false,'errors' => $this->validator->getErrors()]);
        }

        $categoryId = (int) $this->request->getPost('category');
        if (!$this->categoryModel->find($categoryId)) {
            return $this->response->setJSON(['success' => false, 'errors' => ['category' => 'Selected category does not exist.']]);
        }

        $rawItmId = $this->request->getPost('itmId');
        $id = !empty($rawItmId) ? decryptor($rawItmId) : '';

        // size Chart Like Regular ,Meduim,Large etc
        // validate name filed ,width,height,price,multiplier not empty 
        // and validate price and width and height and multiplier is number
        $sizename = $this->request->getPost('size_name');
        $sizewidth = $this->request->getPost('size_width');
        $sizeheight = $this->request->getPost('size_height');
        $sizeprice = $this->request->getPost('size_price');
        $sizemultiplier = $this->request->getPost('size_multiplier');

        
        $sizechartValidator = [];
        if(isset($sizename)){
            if(!empty($sizename)){
                foreach($sizename as $key => $value){
                if(empty($value)) {
                    $sizechartValidator['size_name'.$key] = 'required';
                }
                if(empty($sizewidth[$key]) || !is_numeric($sizewidth[$key])) {
                    $sizechartValidator['size_width'.$key] = 'required|numeric';
                }
                if(empty($sizeheight[$key]) || !is_numeric($sizeheight[$key])) {
                    $sizechartValidator['size_height'.$key] = 'required|numeric';
                }
                // if(empty($sizeprice[$key]) || !is_numeric($sizeprice[$key])) {
                //     $sizechartValidator['size_price'.$key] = 'required';
                // }
                if(empty($sizemultiplier[$key]) || !is_numeric($sizemultiplier[$key])) {
                   // $sizechartValidator['size_multiplier'.$key] = 'required|numeric|greater_than_equal_to[0, true]';
                    $sizechartValidator['size_multiplier'.$key] = 'required';
                }
                }
            }
            if (!empty($sizechartValidator) && !$this->validate($sizechartValidator)) {
                return $this->response->setJSON(['success' => false,'errors' => $this->validator->getErrors()]);
            }

            $sizeChartItems = [];
            if(empty($sizechartValidator)){
                foreach($sizename as $key => $size){
                    $sizeChartItems[]= [
                        'size_name'   => $size,
                        'width'       => $sizewidth[$key] ?? 0,
                        'height'      => $sizeheight[$key] ?? 0,
                        'extra_price' => (isset($sizeprice[$key]) && $sizeprice[$key] !== '') ? (float) $sizeprice[$key] : 0,
                        'multiplier'  => $sizemultiplier[$key] ?? 1,
                    ];
                }
            }
        }
        // close size chart 

        // addons 
         $addons_name = $this->request->getPost('addons_name');
         $addons_price = $this->request->getPost('addons_price');
         $addons_description = $this->request->getPost('addons_description') ?? [];
         $addons_images = $this->request->getFiles()['addons_image'] ?? [];
         $addonDatas = [];
         if(isset($addons_name)){
            $addonsValidator = [];
            if(!empty($addons_name)){
                foreach($addons_name as $key => $value){
                if(empty(trim((string) $value))) {
                 $addonsValidator['addons_name'.$key] = 'required';
                }
                if(!isset($addons_price[$key]) || $addons_price[$key] === '' || !is_numeric($addons_price[$key]) || (float) $addons_price[$key] < 0) {
                 $addonsValidator['addons_price'.$key] = 'required|numeric|greater_than_equal_to[0]';
                }
             }
         }
         if (!empty($addonsValidator) && !$this->validate($addonsValidator)) {
             return $this->response->setJSON(['success' => false,'errors' => $this->validator->getErrors()]);
         }
       
         if(empty($addonsValidator)){
            foreach($addons_name as $key => $value){
                $addonImgPath = '';
                if (empty($id) && !empty($addons_images[$key]) && $addons_images[$key]->isValid() && !$addons_images[$key]->hasMoved()) {
                    $uploadAddonImg = json_decode($this->imgUploader->uploadimg($addons_images[$key], 'product_addons'), true);
                    if (!empty($uploadAddonImg['status']) && !empty($uploadAddonImg['file'])) {
                        $addonImgPath = $uploadAddonImg['file'];
                    }
                }
                $addonDatas[] = [
                    'addon_name'  => trim((string) $value),
                    'addon_price' => (float) ($addons_price[$key] ?? 0),
                    'description' => $addons_description[$key] ?? '',
                    'addon_image' => $addonImgPath,
                    'created_at'  => date('Y-m-d H:i:s'),
                ];
            }
         }
        }
        // close addons 

        //colors
        $colors_name = $this->request->getPost('colors_name');
        $colors_code = $this->request->getPost('colors_code') ?? [];
        $colors_extra = $this->request->getPost('colors_extra') ?? [];
        $colors_image = $this->request->getFiles()['colors_image'] ?? [];
        $colorsData = [];
        if(isset($colors_name) && !empty($colors_name)){
            $colorErrors = [];
            foreach($colors_name as $key => $value){
                if(empty(trim((string) $value))) {
                    $colorErrors['colors_name' . $key] = 'Color name is required.';
                }
                if(empty($colors_code[$key])) {
                    $colorErrors['colors_code' . $key] = 'Color code is required.';
                }
                if(isset($colors_extra[$key]) && $colors_extra[$key] !== '' && (!is_numeric($colors_extra[$key]) || (float) $colors_extra[$key] < 0)) {
                    $colorErrors['colors_extra' . $key] = 'Color extra price must be a non-negative number.';
                }
            }

            if(count($colorErrors) > 0){
                return $this->response->setJSON(['success' => false, 'errors' => $colorErrors]);
            }

            foreach($colors_name as $key => $value){
                if (empty(trim((string) $value))) {
                    continue;
                }
                $colorsData[] = [
                    'color_name'    => trim((string) $value),
                    'color_code'    => $colors_code[$key] ?? '#000000',
                    'extra_price'   => (isset($colors_extra[$key]) && $colors_extra[$key] !== '') ? (float) $colors_extra[$key] : 0,
                    'preview_image' => '',
                    'status'        => 1,
                ];
            }

            // Upload color images if files are present on create
            if(!empty($colors_image) && is_array($colors_image) && empty($id)){
                foreach($colors_image as $key => $image){
                    if ($image && $image->isValid() && !$image->hasMoved() && isset($colorsData[$key])) {
                        $upload = json_decode($this->imgUploader->uploadimg($image, 'product_colors'), true);
                        if(!empty($upload['status']) && !empty($upload['file'])){
                            $colorsData[$key]['preview_image'] = $upload['file'];
                        }
                    }
                }
            }
        }

         
        $file = $this->request->getFile('file');
        $selectedImage = $this->request->getPost('selected_image');
        $imagePath = '';

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Upload new image
            $upload = json_decode($this->imgUploader->uploadimg($file, 'products'), true);
            if (empty($upload['status'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'errors'  => ['file' => $upload['message'] ?? 'Invalid product image format.']
                ]);
            }
            $imagePath = $upload['file'] ?? '';
        } else {
            // Keep old image if no new upload
            $imagePath = $selectedImage;
        }

        // multiple Images
        $selectedImages = $this->request->getPost('selected_images')[0] ?? '[]';
        $selectedImages = html_entity_decode($selectedImages); // decode &quot;
        $selectedImages = json_decode($selectedImages, true);

        $uploadedPaths = [];
        if(!empty($selectedImages)){
        foreach ($selectedImages as $img) {
            if (strpos($img, 'data:image') === 0) {
                // Handle base64 image
                list($type, $data) = explode(';', $img);
                list(, $data) = explode(',', $data);
                $data = base64_decode($data);

                if (strpos($type, 'image/jpeg') !== false) $ext = '.jpeg';
                elseif (strpos($type, 'image/jpg') !== false) $ext = '.jpg';
                elseif (strpos($type, 'image/png') !== false) $ext = '.png';
                elseif (strpos($type, 'image/webp') !== false) $ext = '.webp';
                elseif (strpos($type, 'image/gif') !== false) $ext = '.gif';
                else $ext = '.jpg';

                $fileName = time() . '_' . uniqid() . $ext;
                $uploadPath =  './uploads/products/' . $fileName;

                if (!is_dir(dirname($uploadPath))) {
                    mkdir(dirname($uploadPath), 0777, true);
                }
                file_put_contents($uploadPath, $data);
                $uploadedPaths[] = 'uploads/products/' . $fileName;
                } else {
                    $uploadedPaths[] = $img;
                }
            }
        }


       $baseSlug = slugify((string) $this->request->getPost('title'));
       if ($baseSlug === '') {
           $baseSlug = 'product-' . time();
       }
       $uniqueSlug = $baseSlug;
       $slugCounter = 1;
       while (true) {
           $slugQuery = $this->productManageModel->where('slug', $uniqueSlug);
           if (!empty($id)) {
               $slugQuery->where('id !=', $id);
           }
           if (!$slugQuery->first()) {
               break;
           }
           $uniqueSlug = $baseSlug . '-' . $slugCounter;
           $slugCounter++;
       }

       $regularPriceInput = (float) $this->request->getPost('price');
       $offerManaged      = (string) ($this->request->getPost('offer_section_loaded') ?? '0');
       $offerEnabledInput = $this->request->getPost('offer_enabled') ? true : false;
       $offerTypeInput    = (string) ($this->request->getPost('offer_type') ?? 'fixed');
       $offerValueInput   = $this->request->getPost('offer_value');
       $offerStartInput   = $this->request->getPost('offer_start_date');
       $offerEndInput     = $this->request->getPost('offer_end_date');

       $offerValidation = null;
       if ($offerManaged === '1') {
           $offerValidation = ProductOfferPricing::validateAdminOffer(
               $regularPriceInput,
               $offerEnabledInput,
               $offerTypeInput,
               $offerValueInput,
               $offerStartInput,
               $offerEndInput
           );
           if (!$offerValidation['valid']) {
               return $this->response->setJSON([
                   'success' => false,
                   'errors'  => ['offer_value' => $offerValidation['error']],
               ]);
           }
       }

       // Validate Variants payload if submitted
       $variantsLoaded       = (string) ($this->request->getPost('variants_section_loaded') ?? '0');
       $variantRowIds        = $this->request->getPost('variant_row_id') ?? [];
       $variantNames         = $this->request->getPost('variant_name') ?? [];
       $variantDescs         = $this->request->getPost('variant_description') ?? [];
       $variantFeatures      = $this->request->getPost('variant_features') ?? [];
       $variantRegPrices     = $this->request->getPost('variant_regular_price') ?? [];
       $variantOfferEnabled  = $this->request->getPost('variant_offer_enabled') ?? [];
       $variantOfferTypes    = $this->request->getPost('variant_offer_type') ?? [];
       $variantOfferValues   = $this->request->getPost('variant_offer_value') ?? [];
       $variantOfferStarts   = $this->request->getPost('variant_offer_start') ?? [];
       $variantOfferEnds     = $this->request->getPost('variant_offer_end') ?? [];
       $variantSortOrders    = $this->request->getPost('variant_sort_order') ?? [];
       $variantStatuses      = $this->request->getPost('variant_status') ?? [];
       $variantExistingImgs  = $this->request->getPost('variant_existing_image') ?? [];
       $variantFiles         = $this->request->getFiles()['variant_image'] ?? [];

       $parsedVariants = [];
       if (is_array($variantNames) && !empty($variantNames)) {
           $variantErrors = [];
           foreach ($variantNames as $vIdx => $vName) {
               $vNameTrim = trim((string) $vName);
               $vRegRaw   = $variantRegPrices[$vIdx] ?? '';
               if ($vNameTrim === '' && ($vRegRaw === '' || (float) $vRegRaw === 0.0)) {
                   continue;
               }
               if ($vNameTrim === '') {
                   $variantErrors['variant_name' . $vIdx] = 'Variant name is required.';
                   continue;
               }
               if ($vRegRaw === '' || !is_numeric($vRegRaw) || (float) $vRegRaw < 0) {
                   $variantErrors['variant_regular_price' . $vIdx] = 'Variant regular price must be a non-negative number.';
                   continue;
               }
               $vRegPrice    = (float) $vRegRaw;
               $vOffEnabled  = !empty($variantOfferEnabled[$vIdx]) && (string) $variantOfferEnabled[$vIdx] === '1';
               $vOffType     = (string) ($variantOfferTypes[$vIdx] ?? 'fixed');
               $vOffValue    = $variantOfferValues[$vIdx] ?? '';
               $vOffStart    = $variantOfferStarts[$vIdx] ?? null;
               $vOffEnd      = $variantOfferEnds[$vIdx] ?? null;

               $vOffRes = ProductOfferPricing::validateAdminOffer(
                   $vRegPrice,
                   $vOffEnabled,
                   $vOffType,
                   $vOffValue,
                   $vOffStart,
                   $vOffEnd
               );
               if (!$vOffRes['valid']) {
                   $variantErrors['variant_offer_value' . $vIdx] = "Variant \"{$vNameTrim}\": " . $vOffRes['error'];
                   continue;
               }

               $vImgPath = trim((string) ($variantExistingImgs[$vIdx] ?? ''));
               if (!empty($variantFiles[$vIdx]) && $variantFiles[$vIdx]->isValid() && !$variantFiles[$vIdx]->hasMoved()) {
                   $vUpload = json_decode($this->imgUploader->uploadimg($variantFiles[$vIdx], 'product_variants'), true);
                   if (empty($vUpload['status']) || empty($vUpload['file'])) {
                       $variantErrors['variant_image' . $vIdx] = $vUpload['message'] ?? 'Invalid variant image.';
                       continue;
                   }
                   $vImgPath = $vUpload['file'];
               }

               $parsedVariants[] = [
                   'row_id'              => !empty($variantRowIds[$vIdx]) ? (int) $variantRowIds[$vIdx] : 0,
                   'variant_name'        => $vNameTrim,
                   'variant_description' => trim((string) ($variantDescs[$vIdx] ?? '')),
                   'features_specs'      => trim((string) ($variantFeatures[$vIdx] ?? '')),
                   'regular_price'       => round($vRegPrice, 2),
                   'offer_enabled'       => $vOffRes['offer_enabled'],
                   'offer_type'          => $vOffRes['offer_type'],
                   'offer_value'         => $vOffRes['offer_value'],
                   'offer_price'         => $vOffRes['offer_price'],
                   'discount_percentage' => $vOffRes['discount_percentage'],
                   'offer_start_date'    => $vOffRes['offer_start_date'],
                   'offer_end_date'      => $vOffRes['offer_end_date'],
                   'variant_image'       => $vImgPath,
                   'sort_order'          => (isset($variantSortOrders[$vIdx]) && $variantSortOrders[$vIdx] !== '') ? max(0, (int) $variantSortOrders[$vIdx]) : ($vIdx + 1),
                   'status'              => (isset($variantStatuses[$vIdx]) && (string) $variantStatuses[$vIdx] === '0') ? 0 : 1,
               ];
           }
           if (!empty($variantErrors)) {
               return $this->response->setJSON(['success' => false, 'errors' => $variantErrors]);
           }
       }

       // Validate Installation payload
       $instRequired = $this->request->getPost('installation_required') ? 1 : 0;
       $instTitle    = trim((string) ($this->request->getPost('installation_title') ?? ''));
       $instDesc     = trim((string) ($this->request->getPost('installation_description') ?? ''));
       $instInstr    = trim((string) ($this->request->getPost('installation_instructions') ?? ''));
       $instVideo    = trim((string) ($this->request->getPost('installation_video_url') ?? ''));
       $instCharges  = $this->request->getPost('installation_charges');
       if ($instRequired === 1) {
           if ($instTitle === '') {
               return $this->response->setJSON(['success' => false, 'errors' => ['installation_title' => 'Installation Title is required when Installation Required is Yes.']]);
           }
           if ($instCharges !== '' && $instCharges !== null && (!is_numeric($instCharges) || (float) $instCharges < 0)) {
               return $this->response->setJSON(['success' => false, 'errors' => ['installation_charges' => 'Installation charges cannot be negative.']]);
           }
           if ($instVideo !== '' && !filter_var($instVideo, FILTER_VALIDATE_URL)) {
               return $this->response->setJSON(['success' => false, 'errors' => ['installation_video_url' => 'Please enter a valid video URL (e.g. https://...).']]);
           }
       }

       $data = [
            'product_title'           => trim((string) $this->request->getPost('title')),
            'category_id'             => $categoryId,
            'slug'                    => $uniqueSlug,
            'product_id'              => (int) $this->request->getPost('products'),
            'price'                   => round($regularPriceInput, 2),
            'current_stock'           => (int) $this->request->getPost('current_stock'),
            'status'                  => $this->request->getPost('status') ? 1 : 0,
            'compare_price'           => ($this->request->getPost('compare_price') !== '' && $this->request->getPost('compare_price') !== null) ? (float) $this->request->getPost('compare_price') : 0,
            'price_offer_type'        => (int) ($this->request->getPost('price_offer_type') ?: 1),
            'short_description'       => trim((string) $this->request->getPost('note')),
            'description'             => (string) ($this->request->getPost('description') ?? ''),
            'features_benefits'       => (string) ($this->request->getPost('features_benefits') ?? ''),
            'seo_title'               => trim((string) ($this->request->getPost('meta_title') ?? '')),
            'seo_description'         => trim((string) ($this->request->getPost('meta_description') ?? $this->request->getPost('meta_keywords') ?? '')),
            'seo_keywords'            => trim((string) ($this->request->getPost('seo_keywords') ?? $this->request->getPost('meta_keywords') ?? '')),
            'product_status'          => $this->request->getPost('status') ? 1 : 0,
            'premium_product'         => $this->request->getPost('premium') ? 1 : 0,
            'featured_product'        => $this->request->getPost('featured') ? 1 : 0,
            'latest_product'          => $this->request->getPost('latest') ? 1 : 0,
            'product_type'            => ($this->request->getPost('type') == 'custom' ? 2 : 1),
            'product_more_info_title' => (string) ($this->request->getPost('pointtitle') ?? ''),
            'updated_at'              => date('Y-m-d H:i:s'),
        ];
        if ($offerValidation !== null) {
            $data['offer_enabled']       = $offerValidation['offer_enabled'];
            $data['offer_type']          = $offerValidation['offer_type'];
            $data['offer_value']         = $offerValidation['offer_value'];
            $data['offer_price']         = $offerValidation['offer_price'];
            $data['discount_percentage'] = $offerValidation['discount_percentage'];
            $data['offer_start_date']    = $offerValidation['offer_start_date'];
            $data['offer_end_date']      = $offerValidation['offer_end_date'];
            $data['compare_price']       = 0;
        }
        if (empty($id)) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
      
        if(!empty($imagePath)) {
            $data['product_image'] = str_replace(base_url(),'',$imagePath);
        }

        // customzation fonts data store
        $fonts = $this->request->getPost('fonts');
        $font_base = $this->request->getPost('font_base') ?? [];
        $font_extra = $this->request->getPost('font_extra') ?? [];
        $fontRowIds = $this->request->getPost('font_row_id') ?? [];
        $fontNamesFallback = $this->request->getPost('font_name_fallback') ?? [];
        $fontsSectionLoaded = (string) ($this->request->getPost('fonts_section_loaded') ?? '0');
        $fontFiles = $this->request->getFiles()['font_file'] ?? [];

        $customizationData = [];
        if(!empty($fonts) && is_array($fonts)){
            foreach($fonts as $key => $fontId){
                $rowId = !empty($fontRowIds[$key]) ? (int) $fontRowIds[$key] : 0;
                $fontRow = !empty($fontId) ? $this->fontModel->find($fontId) : null;
                $resolvedFontName = $fontRow['font_name'] ?? trim((string) ($fontNamesFallback[$key] ?? ''));
                if ($resolvedFontName === '' && $rowId > 0 && !empty($id)) {
                    $existingSavedFont = $this->productcustomizationModel
                        ->where('product_id', $id)
                        ->where('id', $rowId)
                        ->first();
                    $resolvedFontName = $existingSavedFont['font_name'] ?? '';
                }
                if ($resolvedFontName === '') {
                    continue;
                }

                $fontFilePath = '';
                $hasExplicitUpload = !empty($fontFiles[$key]) && $fontFiles[$key]->isValid() && !$fontFiles[$key]->hasMoved();
                if ($hasExplicitUpload) {
                    $uploadFont = json_decode($this->imgUploader->uploadimg($fontFiles[$key], 'fonts'), true);
                    if (!empty($uploadFont['status']) && !empty($uploadFont['file'])) {
                        $fontFilePath = $uploadFont['file'];
                    }
                } elseif (!empty($fontRow['font_file'])) {
                    // Inherit font file uploaded in Admin -> Fonts library when no per-product override is uploaded
                    $fontFilePath = $fontRow['font_file'];
                } elseif (!empty($id) && !empty($rowId) && !empty($existingSavedFont['font_file'])) {
                    $fontFilePath = $existingSavedFont['font_file'];
                }
                $customizationData[] = [
                    'row_id'             => $rowId,
                    'font_name'          => $resolvedFontName,
                    'font_file'          => $fontFilePath,
                    'font_has_upload'    => $hasExplicitUpload,
                    'base_price'         => (isset($font_base[$key]) && $font_base[$key] !== '') ? (float) $font_base[$key] : 0,
                    'extra_letter_price' => (isset($font_extra[$key]) && $font_extra[$key] !== '') ? (float) $font_extra[$key] : 0,
                    'status'             => 1,
                ];
            }
        }


        if($id){
          
            $existingSizeDbIds  = $this->sizeChartModel->where('product_id', $id)->findColumn('id');
            $existingSizeDbIds = $existingSizeDbIds ?? [];

            $size_id = $this->request->getPost('size_id') ?? [];
            $formSizeIds = array_filter($size_id);

            /* =========================================
            * DELETE REMOVED ITEMS
            * =========================================*/
            $deleteIds = array_diff($existingSizeDbIds, $formSizeIds);
            if (!empty($deleteIds)) {

                $this->sizeChartModel->whereIn('id', $deleteIds)->delete();
            }
            /* =========================================
            * Insert and update   size chart
            * =========================================*/
            if(!empty($sizename)) {
                foreach($sizename as $key => $size) {

                    if(empty(trim($size))){
                        continue;
                    }
                    
                    $sizeChartData = [
                        'product_id'  => $id,
                        'size_name'   => $size,
                        'width'       => $sizewidth[$key] ?? 0,
                        'height'      => $sizeheight[$key] ?? 0,
                        'extra_price' => (isset($sizeprice[$key]) && $sizeprice[$key] !== '') ? (float) $sizeprice[$key] : 0,
                        'multiplier'  => $sizemultiplier[$key] ?? 1,
                        'status'      => 1
                    ];
                    if(!empty($size_id[$key])){
                        $this->sizeChartModel->update($size_id[$key], $sizeChartData);
                    }else{
                        $this->sizeChartModel->insert($sizeChartData);
                    }
                }
            }
             /* =========================================
            * close  size chart
            * =========================================*/ 
            
            $colorIds = $this->request->getPost('color_id')?? [];
            $colorImages   = $this->request->getFiles()['colors_image'] ?? [];
            $existingcolourIds  = $this->productColorModel->where('product_id', $id)->findColumn('id');
            $existingcolourIds = $existingcolourIds ?? [] ;
            $fromColoursIds = array_filter($colorIds);


            // DELETE REMOVED ITEMS
            $deletedIds = array_diff($existingcolourIds,$fromColoursIds);
            if(!empty($deletedIds)){
                foreach($deletedIds as $colourItem){
                    $oldColor = $this->productColorModel->find($colourItem);
                    if(!empty($oldColor['preview_image']) && file_exists(FCPATH . $oldColor['preview_image'])){
                        unlink(FCPATH . $oldColor['preview_image']);
                    }
                    $this->productColorModel->where('id', $colourItem)->delete();
                }
            }
            if(!empty($colors_name)){
                foreach($colors_name as $index => $colour){

                    if(empty(trim((string) $colour))){
                        continue;
                    }
                    $colorOldImage = '';

                    if (!empty($colorIds[$index])) {

                        $oldData = $this->productColorModel->find($colorIds[$index]);
                        $colorOldImage = $oldData['preview_image'] ?? '';
                    }
                    $colorImagePath = $colorOldImage;
                    if (!empty($colorImages[$index]) && $colorImages[$index]->isValid() && !$colorImages[$index]->hasMoved()) {

                       /* DELETE OLD IMAGE*/
                        if (!empty($colorOldImage) && file_exists(FCPATH . $colorOldImage)) {
                            unlink(FCPATH . $colorOldImage);
                        }

                        /* CUSTOM UPLOADER*/
                        $upload = json_decode($this->imgUploader->uploadimg($colorImages[$index],'product_colors'),true);

                       

                        if (!empty($upload['status']) && $upload['status'] == true) {
                            $colorImagePath = $upload['file'];
                        }
                    }


                     $colorData = [
                        'product_id'    => $id,
                        'color_name'    => trim((string) $colour),
                        'color_code'    => $colors_code[$index] ?? '#000000',
                        'extra_price'   => (isset($colors_extra[$index]) && $colors_extra[$index] !== '') ? (float) $colors_extra[$index] : 0,
                        'preview_image' => $colorImagePath,
                        'status'        => 1
                    ];
                    if(!empty($colorIds[$index])){
                        $this->productColorModel->update($colorIds[$index], $colorData);
                    }else{
                        $this->productColorModel->insert($colorData);
                    }
                }
            }
         // close Colour 
        // Open addon
        $addonIds = $this->request->getPost('addon_id')?? [];
        $existingAddonIds  = $this->productaddonModel->where('product_id', $id)->findColumn('id');
        $existingAddonIds = $existingAddonIds ?? [];
        $fromaddonids = array_filter($addonIds);
        
        // DELETE REMOVED ITEMS
        $deletedAddonIds = array_diff($existingAddonIds,$fromaddonids);
        if(!empty($deletedAddonIds)) {
            foreach ($deletedAddonIds as $delAddonId) {
                $oldAddon = $this->productaddonModel->find($delAddonId);
                if (!empty($oldAddon['addon_image']) && file_exists(FCPATH . $oldAddon['addon_image'])) {
                    unlink(FCPATH . $oldAddon['addon_image']);
                }
            }
            $this->productaddonModel->whereIn('id', $deletedAddonIds)->delete();
        }
        
        if(!empty($addons_name)){

            foreach($addons_name as $index => $addOn){

                if(empty(trim((string) $addOn))) {
                    continue;
                }

                $addonOldImg = '';
                if (!empty($addonIds[$index])) {
                    $existingAddonRow = $this->productaddonModel->find($addonIds[$index]);
                    $addonOldImg = $existingAddonRow['addon_image'] ?? '';
                }
                $addonImgPath = $addonOldImg;
                if (!empty($addons_images[$index]) && $addons_images[$index]->isValid() && !$addons_images[$index]->hasMoved()) {
                    if (!empty($addonOldImg) && file_exists(FCPATH . $addonOldImg)) {
                        unlink(FCPATH . $addonOldImg);
                    }
                    $uploadAddon = json_decode($this->imgUploader->uploadimg($addons_images[$index], 'product_addons'), true);
                    if (!empty($uploadAddon['status']) && !empty($uploadAddon['file'])) {
                        $addonImgPath = $uploadAddon['file'];
                    }
                }

                $addOndatas = [
                    'product_id'  => $id,
                    'addon_name'  => trim((string) $addOn),
                    'addon_price' => (isset($addons_price[$index]) && $addons_price[$index] !== '') ? (float) $addons_price[$index] : 0,
                    'description' => $addons_description[$index] ?? '',
                    'addon_image' => $addonImgPath,
                ];

                if(!empty($addonIds[$index])){
                     $this->productaddonModel->update($addonIds[$index], $addOndatas);
                }else{
                    $addOndatas['created_at'] = date('Y-m-d H:i:s');
                    $this->productaddonModel->insert($addOndatas);
                }
                
            }
        }

            // Sync fonts when the Font section was loaded in Edit mode (update existing, add new, remove deleted without duplicating)
            if ($fontsSectionLoaded === '1' || isset($_POST['font_row_id'])) {
                $existingFontDbIds = $this->productcustomizationModel->where('product_id', $id)->findColumn('id');
                $existingFontDbIds = $existingFontDbIds ?? [];
                $keptFontIds = array_map('intval', array_filter(is_array($fontRowIds) ? $fontRowIds : []));
                $deletedFontIds = array_diff($existingFontDbIds, $keptFontIds);
                if (!empty($deletedFontIds)) {
                    foreach ($deletedFontIds as $delFontId) {
                        $oldFontRow = $this->productcustomizationModel->where('product_id', $id)->where('id', $delFontId)->first();
                        if (!empty($oldFontRow['font_file']) && file_exists(FCPATH . $oldFontRow['font_file'])) {
                            $stillUsed = $this->productcustomizationModel
                                ->where('font_file', $oldFontRow['font_file'])
                                ->where('id !=', $delFontId)
                                ->countAllResults();
                            if ($stillUsed === 0) {
                                unlink(FCPATH . $oldFontRow['font_file']);
                            }
                        }
                    }
                    $this->productcustomizationModel->where('product_id', $id)->whereIn('id', $deletedFontIds)->delete();
                }
            }

            if (!empty($customizationData)) {
                foreach ($customizationData as $fontItemData) {
                    $rowId            = (int) ($fontItemData['row_id'] ?? 0);
                    $hasExplicitFile  = !empty($fontItemData['font_has_upload']);
                    unset($fontItemData['row_id'], $fontItemData['font_has_upload']);

                    $existingFontRow = null;
                    if ($rowId > 0) {
                        $existingFontRow = $this->productcustomizationModel
                            ->where('product_id', $id)
                            ->where('id', $rowId)
                            ->first();
                    }
                    if (!$existingFontRow) {
                        $existingFontRow = $this->productcustomizationModel
                            ->where('product_id', $id)
                            ->where('font_name', $fontItemData['font_name'])
                            ->first();
                    }

                    if ($existingFontRow) {
                        $fontUpdate = [
                            'font_name'          => $fontItemData['font_name'],
                            'base_price'         => $fontItemData['base_price'],
                            'extra_letter_price' => $fontItemData['extra_letter_price'],
                            'status'             => 1,
                        ];
                        if ($hasExplicitFile && !empty($fontItemData['font_file'])) {
                            $fontUpdate['font_file'] = $fontItemData['font_file'];
                        } elseif (empty($existingFontRow['font_file']) && !empty($fontItemData['font_file'])) {
                            $fontUpdate['font_file'] = $fontItemData['font_file'];
                        }
                        $this->productcustomizationModel->update($existingFontRow['id'], $fontUpdate);
                    } else {
                        $fontItemData['product_id'] = $id;
                        $this->productcustomizationModel->insert($fontItemData);
                    }
                }
            }
                              
            $this->productManageModel->update($id,$data);
            $this->syncProductVariants((int) $id, $parsedVariants, $variantsLoaded === '1');
            $this->syncProductInstallation((int) $id, $instRequired, $instTitle, $instDesc, $instInstr, $instVideo, $instCharges);
            $this->syncProductSpecifications((int) $id);
             if(!empty($uploadedPaths)) {
                foreach ($uploadedPaths as $url) {
                        
                        $this->productvariantImagesModel->insert(['product_id'=> $id,'image' => str_replace(base_url(),'',$url)]);
                }
            }
            $message = 'Data successfully updated';
            $validStatus = true;
        }else{
            $insertId = $this->productManageModel->insert($data,true);
           if($insertId){
                $this->syncProductVariants((int) $insertId, $parsedVariants, true);
                $this->syncProductInstallation((int) $insertId, $instRequired, $instTitle, $instDesc, $instInstr, $instVideo, $instCharges);
                $this->syncProductSpecifications((int) $insertId);

           
                if(is_array($addonDatas) && count($addonDatas) > 0){
                        foreach ($addonDatas as &$addon) {
                            $addon['product_id'] = $insertId;
                        }
                    $this->productaddonModel->insertBatch($addonDatas);
                }
                if(!empty($sizeChartItems) && count($sizeChartItems) > 0){
                        foreach ($sizeChartItems as &$sizeChart) {
                            $sizeChart['product_id'] = $insertId;
                        }
                    $this->sizeChartModel->insertBatch($sizeChartItems);
                }
                if(is_array($colorsData) && count($colorsData) > 0){
                        foreach ($colorsData as &$colorData) {
                            $colorData['product_id'] = $insertId;
                        }
                    $this->productColorModel->insertBatch($colorsData);
                }

                if(!empty($uploadedPaths) && count($uploadedPaths) > 0){
                    $variantRows = [];
                    foreach ($uploadedPaths as $url) {
                        $variantRows[] = [
                            'product_id' => $insertId,
                            'image'      => str_replace(base_url(), '', (string) $url),
                        ];
                    }
                    if (!empty($variantRows)) {
                        $this->productvariantImagesModel->insertBatch($variantRows);
                    }
                }       
                if(!empty($customizationData) && count($customizationData) > 0){
                    $fontInsertRows = [];
                    $seenFontNames = [];
                    foreach ($customizationData as $customization) {
                        unset($customization['row_id'], $customization['font_has_upload']);
                        $normKey = strtolower(trim((string) ($customization['font_name'] ?? '')));
                        if ($normKey === '' || isset($seenFontNames[$normKey])) {
                            continue;
                        }
                        $seenFontNames[$normKey] = true;
                        $customization['product_id'] = $insertId;
                        $fontInsertRows[] = $customization;
                    }
                    if (!empty($fontInsertRows)) {
                        $this->productcustomizationModel->insertBatch($fontInsertRows);
                    }
                }   
                    $message = 'Data successfully added';
                    $validStatus = true;
            }else{
                $message = 'Data not added';
                $validStatus = false;
            }
        }
        return $this->response->setJSON(['success' => $validStatus,'message' => $message]);
    }

    public function getinfo($id =false) {
       
        if(!haspermission('','create_product_management')) {
            return $this->response->setJSON(['success' => false,'message' => lang('Custom.permissiondenied')]);
        }
        $product = [];
        $id = decryptor($id);
        $data = $this->productManageModel->getInfo($id);
        $productId = null;
        if($data){
            foreach($data as $row) {
                $productId = $row->id;

                if(!isset($product[$productId])) {
                    $product[$productId] = [
                        'id' => encryptor($row->id),
                        'product_title' => $row->product_title,
                        'product_id' => $row->product_id,
                        'category_id' => $row->category_id,
                        'price' => $row->price,
                        'compare_price' => $row->compare_price,
                        'image' => validImg($row->product_image),
                        'product_status' => $row->product_status,
                        'seo_title' => $row->seo_title,
                        'seo_description' => $row->seo_description,
                        'seo_keywords' => $row->seo_keywords ?? '',
                        'short_description' => $row->short_description,
                        'description' => $row->description,
                        'features_benefits' => $row->features_benefits ?? '',
                        'price_offer_type' => $row->price_offer_type,
                        'offer_enabled' => $row->offer_enabled ?? null,
                        'offer_type' => $row->offer_type ?? 'fixed',
                        'offer_value' => $row->offer_value ?? 0,
                        'offer_price' => $row->offer_price ?? 0,
                        'discount_percentage' => $row->discount_percentage ?? 0,
                        'offer_start_date' => $row->offer_start_date ?? '',
                        'offer_end_date' => $row->offer_end_date ?? '',
                        'premium_product' => $row->premium_product,
                        'product_type' => $row->product_type,
                        'latest_product' => $row->latest_product,
                        'featured_product' => $row->featured_product,
                        'created_at' => $row->created_at,
                        'updated_at' => $row->updated_at,
                        'variantimages' => [],
                        'highlights'    => [],
                        'product_size' => [],
                        'product_color' => [],
                        'product_addon' => [],
                        'product_fonts' => [],
                        'product_variants' => [],
                        'product_installation' => null,
                        'product_specifications' => [],
                    ];
                }
                if($row->variantimages) {

                    $product[$productId]['variantimages'][] = [
                        'image' => $row->variantimages,
                        'id' => encryptor($row->variantimageid)
                    ];
                }
            }

            if ($productId) {
                // product size
                $product[$productId]['product_size'] = $this->sizeChartModel->where('product_id',$productId)->findAll();
                // product color
                $product[$productId]['product_color'] = $this->productColorModel->where('product_id',$productId)->findAll();
                // product addon (include addon_description alias expected by admin edit UI)
                $addonsList = $this->productaddonModel->where('product_id',$productId)->findAll();
                foreach ($addonsList as &$addonRow) {
                    $addonRow['addon_description'] = $addonRow['description'] ?? '';
                }
                $product[$productId]['product_addon'] = $addonsList;
                // product fonts (attach matching master font ID so edit dropdown pre-selects cleanly)
                $masterFonts = $this->fontModel->getActiveFonts();
                $fontIdByName = [];
                foreach ($masterFonts as $mf) {
                    $fontIdByName[strtolower(trim((string) ($mf['font_name'] ?? '')))] = $mf['id'];
                }
                $savedFonts = $this->productcustomizationModel->where('product_id', $productId)->orderBy('id', 'ASC')->findAll();
                foreach ($savedFonts as &$sf) {
                    $sfKey = strtolower(trim((string) ($sf['font_name'] ?? '')));
                    $sf['master_font_id'] = $fontIdByName[$sfKey] ?? '';
                }
                $product[$productId]['product_fonts'] = $savedFonts;
                $product[$productId]['available_fonts'] = $masterFonts;
                $product[$productId]['product_variants'] = $this->productVariantModel->getAllByProduct((int) $productId);
                $product[$productId]['product_installation'] = $this->productInstallationModel->getByProduct((int) $productId);
                $product[$productId]['product_specifications'] = $this->productSpecificationModel->getByProduct((int) $productId);
            }
        }


        $product = array_values($product);
        if (empty($product)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Product not found', 'result' => []]);
        }
        return $this->response->setJSON(['success' => true,'message' => lang('Custom.success'),'result' => $product]);
    }
    
    public function glleryDelete($id) {
        if(!hasPermission('','create_product_management')) {
            return $this->response->setJSON(['success' => false , 'message' => lang('Custom.permissionDenied')]);
        }
        if(!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false , 'message' => lang('Custom.invalidRequest')]);
        }
       
        if(empty($id)) {
            return $this->response->setJSON(['success' => false , 'message' => 'Invalid ID']);
        }
        $status = false;
        $msg = '';
        $decodedId = decryptor($id);
        $item = $this->productvariantImagesModel->find($decodedId);
        if($item) {
            if (!empty($item['image']) && file_exists(FCPATH . $item['image'])) {
                unlink(FCPATH . $item['image']);
            }
            if($this->productvariantImagesModel->where(['id' => $decodedId])->delete()) {
                $status  = true;
                $msg = 'Successfully Deleted';
            }else{
                $msg = '!Opps try agian';
            }
        }else{
            $msg = '!Opps try agian';
        }
        return $this->response->setJSON(['success' => $status , 'message' => $msg]);
    }

    public function delete($id) {
        if(!hasPermission('','delete_product_management')) {
            return $this->response->setJSON(['success' => false , 'message' => lang('Custom.permissionDenied')]);
        }
        if(!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false , 'message' => lang('Custom.invalidRequest')]);
        }
      
        $status = false;
        $msg = '';
        $item = $this->productManageModel->find(decryptor($id));
        if($item) {
            if($this->productManageModel->update(decryptor($id),['product_status'=>2])) {
                $status  = true;
                $msg = 'Successfully Deleted';
            }else{
                $msg = '!Opps try agian';
            }
        }else{
            $msg = '!Opps try agian';
        }
        return $this->response->setJSON(['success' => $status , 'message' => $msg]);
    }

    private function syncProductVariants(int $productId, array $variants, bool $variantsSectionLoaded): void
    {
        if (!$variantsSectionLoaded && empty($variants)) {
            return;
        }

        $existingRows = $this->productVariantModel->where('product_id', $productId)->findAll();
        $existingIds  = array_column($existingRows, 'id');
        $keptIds      = [];
        $now          = date('Y-m-d H:i:s');

        foreach ($variants as $v) {
            $rowId = (int) ($v['row_id'] ?? 0);
            unset($v['row_id']);
            $v['product_id'] = $productId;
            $v['updated_at'] = $now;

            if ($rowId > 0 && in_array($rowId, $existingIds, true)) {
                $oldRow = null;
                foreach ($existingRows as $er) {
                    if ((int) $er['id'] === $rowId) {
                        $oldRow = $er;
                        break;
                    }
                }
                if ($oldRow && !empty($oldRow['variant_image']) && $oldRow['variant_image'] !== $v['variant_image']) {
                    $this->safeUnlinkUpload($oldRow['variant_image'], 'uploads/product_variants/');
                }
                $this->productVariantModel->update($rowId, $v);
                $keptIds[] = $rowId;
            } else {
                $v['created_at'] = $now;
                $this->productVariantModel->insert($v);
            }
        }

        $deletedIds = array_diff($existingIds, $keptIds);
        if (!empty($deletedIds)) {
            foreach ($existingRows as $er) {
                if (in_array((int) $er['id'], $deletedIds, true) && !empty($er['variant_image'])) {
                    $this->safeUnlinkUpload($er['variant_image'], 'uploads/product_variants/');
                }
            }
            $this->productVariantModel->where('product_id', $productId)->whereIn('id', $deletedIds)->delete();
        }
    }

    private function syncProductInstallation(int $productId, int $required, string $title, string $desc, string $instr, string $videoUrl, $charges): void
    {
        if ((string) ($this->request->getPost('installation_section_loaded') ?? '0') !== '1' && $required === 0 && $title === '') {
            return;
        }

        $existing      = $this->productInstallationModel->where('product_id', $productId)->first();
        $oldImages     = $existing ? (json_decode((string) ($existing['installation_images'] ?? '[]'), true) ?: []) : [];
        $keptImagesRaw = $this->request->getPost('existing_installation_images') ?? [];
        $keptImages    = is_array($keptImagesRaw) ? array_values(array_filter(array_map('trim', $keptImagesRaw))) : [];

        // Clean up removed installation images safely
        foreach ($oldImages as $oldImg) {
            if (!in_array($oldImg, $keptImages, true)) {
                $this->safeUnlinkUpload($oldImg, 'uploads/product_installations/');
            }
        }

        $instFiles = $this->request->getFiles()['installation_images'] ?? [];
        if (is_array($instFiles)) {
            foreach ($instFiles as $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $upload = json_decode($this->imgUploader->uploadimg($file, 'product_installations'), true);
                    if (!empty($upload['status']) && !empty($upload['file'])) {
                        $keptImages[] = $upload['file'];
                    }
                }
            }
        }

        $now  = date('Y-m-d H:i:s');
        $save = [
            'product_id'                => $productId,
            'installation_required'     => $required,
            'installation_title'        => $title,
            'installation_description'  => $desc,
            'installation_instructions' => $instr,
            'installation_images'       => json_encode(array_values(array_unique($keptImages))),
            'installation_video_url'    => $videoUrl,
            'installation_charges'      => ($charges !== '' && $charges !== null && is_numeric($charges)) ? round(max(0, (float) $charges), 2) : 0.00,
            'updated_at'                => $now,
        ];

        if ($existing) {
            $this->productInstallationModel->update($existing['id'], $save);
        } else {
            $save['created_at'] = $now;
            $this->productInstallationModel->insert($save);
        }
    }

    private function syncProductSpecifications(int $productId): void
    {
        if ((string) ($this->request->getPost('specs_section_loaded') ?? '0') !== '1') {
            return;
        }

        $specNames  = $this->request->getPost('spec_name') ?? [];
        $specValues = $this->request->getPost('spec_value') ?? [];
        $specOrders = $this->request->getPost('spec_sort_order') ?? [];

        $this->productSpecificationModel->where('product_id', $productId)->delete();

        $rows = [];
        $now  = date('Y-m-d H:i:s');
        if (is_array($specNames)) {
            foreach ($specNames as $idx => $name) {
                $n = trim((string) $name);
                $v = trim((string) ($specValues[$idx] ?? ''));
                if ($n === '' || $v === '') {
                    continue;
                }
                $rows[] = [
                    'product_id' => $productId,
                    'spec_name'  => $n,
                    'spec_value' => $v,
                    'sort_order' => (isset($specOrders[$idx]) && $specOrders[$idx] !== '') ? max(0, (int) $specOrders[$idx]) : ($idx + 1),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        if (!empty($rows)) {
            $this->productSpecificationModel->insertBatch($rows);
        }
    }

    private function safeUnlinkUpload(string $path, string $allowedPrefix): void
    {
        $clean = ltrim(str_replace('\\', '/', $path), '/');
        if (strpos($clean, $allowedPrefix) !== 0) {
            return;
        }
        $full = FCPATH . $clean;
        if (is_file($full)) {
            @unlink($full);
        }
    }

}