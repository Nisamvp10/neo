<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use App\Models\ProductManageModel;
use App\Models\CategoryModel;
use App\Models\SizechartModel;
use App\Models\ProductaddonModel;
use App\Models\ColoursModel;
use App\Models\ProductvariantImagesModel;
use App\Services\ProductService;
use App\Models\ProductFontsModel;
use App\Models\ProductVariantModel;
use App\Models\ProductInstallationModel;
use App\Models\ProductSpecificationModel;
use App\Libraries\ProductOfferPricing;
class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $productManageModel;
    protected $productSizeModel;
    protected $productAddonModel;
    protected $productColorModel;
    protected $productVariantImagesModel;
    protected $productService;
    protected $productFontsModel;
    protected $productVariantModel;
    protected $productInstallationModel;
    protected $productSpecificationModel;

    function __construct()
    {
        ProductOfferPricing::ensureColumns();
        $this->productModel = new ProductManageModel();
        $this->categoryModel = new CategoryModel();
        $this->productManageModel = new ProductManageModel();
        $this->productSizeModel = new SizechartModel();
        $this->productAddonModel = new ProductaddonModel();
        $this->productColorModel = new ColoursModel();
        $this->productVariantImagesModel = new ProductvariantImagesModel();
        $this->productService = new ProductService();
        $this->productFontsModel = new ProductFontsModel();
        $this->productVariantModel = new ProductVariantModel();
        $this->productInstallationModel = new ProductInstallationModel();
        $this->productSpecificationModel = new ProductSpecificationModel();
    }
    public function index()
    {
        $page = "Products";
        $search = ltrim($this->request->getGet('search')) ?? '';
        $products = getCollections('all',$search);
        return view('frontend/products/index',compact('products','page'));
    }
   public function details()
    {
        $categorySlug = $this->request->getGet('category');
        $perPage = 12;
        $page = "Products";

        $category = null;

        if ($categorySlug) {
            $category = $this->categoryModel
                ->where('slug', $categorySlug)
                ->first();
        }
        if ($category) {
            $products = $this->productModel->getProducts($category['id'], $perPage);
        } else {
            $products = $this->productModel->getProducts(false, $perPage);
        } 

        return view('frontend/products/index', [
            'products' => $products,
            'pager'    => $this->productModel->pager,
            'category' => $categorySlug,
            'page' => $page
        ]);
    }

    public function singleDetails($slug=false) {
        
        if(empty($slug)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $product = $this->productModel->where(['product_status' => 1,'slug'=>$slug])->first();
        if(empty($product)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $page = "Products";
        $pageTitle = $product['product_title'];
        // product size
        $productSize = $this->productSizeModel->where(['product_id' => $product['id']])->orderBy('extra_price', 'ASC')->orderBy('id', 'ASC')->findAll();
        // product addon
        $productAddon = $this->productAddonModel->where(['product_id' => $product['id']])->orderBy('id', 'ASC')->findAll();
        // product color
        $productColor = $this->productColorModel->where(['product_id' => $product['id']])->orderBy('id', 'ASC')->findAll();
        // product variant images
        $productVariantImages = $this->productVariantImagesModel->where(['product_id' => $product['id']])->orderBy('id', 'ASC')->findAll();
        // product fonts (attach master Fonts library font_file fallback if per-product font_file is empty)
        $productFonts = $this->productFontsModel->where(['product_id' => $product['id']])->orderBy('base_price', 'ASC')->orderBy('id', 'ASC')->findAll();
        if (!empty($productFonts)) {
            $masterFonts = (new \App\Models\FontsModel())->findAll();
            $masterFileByName = [];
            foreach ($masterFonts as $mf) {
                $mName = strtolower(trim((string) ($mf['font_name'] ?? '')));
                $mFile = trim((string) ($mf['font_file'] ?? ''));
                if ($mName !== '' && $mFile !== '') {
                    $masterFileByName[$mName] = $mFile;
                }
            }
            foreach ($productFonts as &$pf) {
                if (empty($pf['font_file'])) {
                    $pfKey = strtolower(trim((string) ($pf['font_name'] ?? '')));
                    if (isset($masterFileByName[$pfKey])) {
                        $pf['font_file'] = $masterFileByName[$pfKey];
                    }
                }
            }
            unset($pf);
        }
        // dynamic variants, installation & specifications
        $productVariants = $this->productVariantModel->getActiveByProduct((int) $product['id']);
        $productInstallation = $this->productInstallationModel->getByProduct((int) $product['id']);
        $productSpecifications = $this->productSpecificationModel->getByProduct((int) $product['id']);

        // SEO Meta Data
        $metaTitle = !empty($product['seo_title']) ? $product['seo_title'] : $pageTitle;
        $metaDescription = $product['seo_description'] ?? '';
        $metaKeywords = $product['seo_keywords'] ?? '';

        return view('frontend/products/productdetials',compact(
            'product','page','pageTitle','productSize','productAddon','productColor','productVariantImages','productFonts',
            'productVariants','productInstallation','productSpecifications','metaTitle','metaDescription','metaKeywords'
        ));
    } 

    public function calculateProductPrice() {
        if(!empty($this->request->getPost())) {
            $result = $this->productService->calculateProductPrice($this->request->getPost());
            if($result){
                $result['success'] = true;
                $result['rawSalesPrice'] = $result['salesPrice'];
                $result['rawBasePrice']  = $result['basePrice'];
                $result['salesPrice'] = money_format_custom($result['salesPrice']);
                $result['basePrice']  = money_format_custom($result['basePrice']);
                $result['discountBadge'] = !empty($result['hasOffer']) && (float) ($result['discountPercentage'] ?? 0) > 0
                    ? (rtrim(rtrim(number_format((float) $result['discountPercentage'], 2), '0'), '.') . '% OFF')
                    : '';
            }else{
                $result['success'] = false;
                $result['message'] = "Data not found";
            }
        }else{
            $result['success'] = false;
            $result['message'] = "Data not found";
        }
        return $this->response->setJSON($result);
    }

}