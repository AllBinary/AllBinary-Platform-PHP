<?php
// Generated Code Do Not Modify
namespace views\admin\inventory;

class InventoryItemView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\communication\http\request\RequestMapInterface {
    public $logUtil = null;
    public $basicItemData = null;
    public $request = null;
    public $imageFileName = null;
    public $mediaData = null;
    public $itemInterface = null;
    public $downloadableItemVector = null;
    public $requestHashMap = null;
    public static $jci_InventoryItemView = false;
    public static $TYPE_ID = 10;

    public static function jclinit() {
        if (self::$jci_InventoryItemView) {
            return;
        }
        self::$jci_InventoryItemView = true;
    }

    public function initFields_InventoryItemView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }
    public function jinit_InventoryItemView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_InventoryItemView();
        $this->request = $this->getPageContext_0()->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function jinit_InventoryItemView_2($transformInfoInterface, $empty) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_InventoryItemView();
        $this->request = $this->getPageContext_0()->getRequest_0();
        return $this;
    }
    public function getTypeId_0() {
        return self::$TYPE_ID;
    }
    public function getFormData_0() {
        $this->setRequestHashMap_1((new \org\allbinary\logic\communication\http\request\MultipartRequestParams())->jinit_MultipartRequestParams_1($this->request)->toHashMap_0());
        $imageFileItemObject = $this->getRequestHashMap_0()->get_1($this->basicItemData->IMAGE);
        if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($imageFileItemObject)) {
            $fileItem = $imageFileItemObject;
            if ((($fileItem !== null) && ($fileItem->getSize_0() > 1))) {
                $this->imageFileName = \org\allbinary\logic\communication\http\request\HttpRequestUtil::getInstance_0()->generateFileName_1($fileItem->getName_0());
                $pathData = \org\allbinary\logic\io\path\AbPathData::getInstance_0();
                $pathUtil = \org\allbinary\logic\io\path\PathUtil::getInstance_0();
                $this->mediaData = \org\allbinary\logic\visual\media\MediaData::get_1($pathData->getExtension_1($this->imageFileName));
                $this->imageFileName = $pathUtil->getWithoutExtension_1($this->imageFileName);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('Uploaded File Data: ');
                    $stringBuffer->append_1($this->imageFileName);
                    $stringBuffer->append_1(' Extension: ');
                    $stringBuffer->append_1($this->mediaData->getName_0());
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'getFormData()');
                }
            }
        }
        $this->itemInterface = (new \org\allbinary\business\user\commerce\inventory\item\BasicItem())->jinit_BasicItem_1($this->getRequestHashMap_0());
    }
    public function addDomNodeInterfaces_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $downloadableItem = null;
        $size = $this->downloadableItemVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $downloadableItem = $this->downloadableItemVector->get_1($index);
            $vector->add_1((new \org\allbinary\business\user\commerce\inventory\item\download\DownloadableItemView())->jinit_DownloadableItemView_1($downloadableItem));
        }
        $this->addDomNodeInterface_1((new \org\allbinary\business\user\commerce\inventory\item\BasicItemView())->jinit_BasicItemView_2($this->itemInterface, $vector));
    }
    public function getItemInterface_0() {
        return $this->itemInterface;
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN76825) {
            $jcN76825 = \JR::caught($jxN76825);
            if (($jcN76825 instanceof \java\lang\Exception)) {
                $e = $jcN76825;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN76825;
            }
        }
    }
    public function processImageFiles_0() {
        $set = $this->getRequestHashMap_0()->keySet_0();
        $fieldNameArray = $set->toArray_0();
        $size = \count($fieldNameArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $fieldName = $fieldNameArray[$index];
            if ((\JS::compareTo_1($fieldName, $this->basicItemData->IMAGE) == 0)) {
                $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getWeblisketSession_0()->getStoreName_0());
                $inventoryUploadMediaUtil = (new \views\admin\inventory\InventoryUploadMediaUtil())->jinit_InventoryUploadMediaUtil_2($storeFrontInterface, $this->itemInterface);
                $fileItem = $this->getRequestHashMap_0()->get_1($this->basicItemData->IMAGE);
                $this->itemInterface = $inventoryUploadMediaUtil->saveFiles_3($fileItem->get_0(), $this->imageFileName, $this->mediaData);
            }
        }
    }
    public function setRequestHashMap_1($requestHashMap) {
        $this->requestHashMap = $requestHashMap;
    }
    public function getRequestHashMap_0() {
        return $this->requestHashMap;
    }
}

\views\admin\inventory\InventoryItemView::jclinit();

