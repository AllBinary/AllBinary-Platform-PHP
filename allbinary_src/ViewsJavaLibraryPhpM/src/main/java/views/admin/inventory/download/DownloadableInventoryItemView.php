<?php
// Generated Code Do Not Modify
namespace views\admin\inventory\download;

class DownloadableInventoryItemView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\communication\http\request\RequestMapInterface {
    public $logUtil = null;
    public $basicItemData = null;
    public $request = null;
    public $id = null;
    public $itemInterface = null;
    public $downloadableItem = null;
    public $requestHashMap = null;
    public static $jci_DownloadableInventoryItemView = false;
    public static $TYPE_ID = 11;

    public static function jclinit() {
        if (self::$jci_DownloadableInventoryItemView) {
            return;
        }
        self::$jci_DownloadableInventoryItemView = true;
    }

    public function initFields_DownloadableInventoryItemView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }
    public function jinit_DownloadableInventoryItemView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_DownloadableInventoryItemView();
        $this->request = $this->getPageContext_0()->getRequest_0();
        $this->getFormData_0();
        return $this;
    }
    public function jinit_DownloadableInventoryItemView_2($transformInfoInterface, $empty) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_DownloadableInventoryItemView();
        $this->request = $this->getPageContext_0()->getRequest_0();
        return $this;
    }
    public function getTypeId_0() {
        return self::$TYPE_ID;
    }
    public function getFormData_0() {
        $this->setRequestHashMap_1((new \org\allbinary\logic\communication\http\request\MultipartRequestParams())->jinit_MultipartRequestParams_1($this->request)->toHashMap_0());
        $this->id = $this->getRequestHashMap_0()->get_1($this->basicItemData->ID);
    }
    public function addDomNodeInterfaces_0() {
        $vector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        if (($this->downloadableItem !== null)) {
            $vector->add_1((new \org\allbinary\business\user\commerce\inventory\item\download\DownloadableItemView())->jinit_DownloadableItemView_1($this->downloadableItem));
        }
        $this->addDomNodeInterface_1((new \org\allbinary\business\user\commerce\inventory\item\BasicItemView())->jinit_BasicItemView_2($this->itemInterface, $vector));
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN77160) {
            $jcN77160 = \JR::caught($jxN77160);
            if (($jcN77160 instanceof \java\lang\Exception)) {
                $e = $jcN77160;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN77160;
            }
        }
    }
    public function processFile_1($fileItem) {
        $fileName = $fileItem->getName_0();
        $fullPath = $this->getItemFilePath_0();
        $itemResourceFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($fullPath);
        $itemResourceFile->mkdir_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($fullPath);
        $stringBuffer->append_1($fileName);
        $this->logUtil->putF_3(('FileName: ' . \JR::s($fileName)), $this, 'processFile()');
        $file = \org\allbinary\logic\io\file\AbFile::createAbFile_1($stringBuffer->toString_0());
        $this->logUtil->putF_3($file->getPath_0(), $this, 'processFiles()');
        $file->createNewFile_0();
        $byteArray = $fileItem->get_0();
        \org\allbinary\logic\io\file\FileUtil::getInstance_0()->write_2((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($byteArray), $file);
    }
    public function unzip_1($fileItem) {
        $fileName = $fileItem->getName_0();
        $fullPath = $this->getItemFilePath_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($fullPath);
        $stringBuffer->append_1($fileName);
        $this->logUtil->putF_3(('FileName: ' . \JR::s($fileName)), $this, 'unzip()');
        $file = \org\allbinary\logic\io\file\AbFile::createAbFile_1($stringBuffer->toString_0());
        $this->logUtil->putF_3($file->getPath_0(), $this, 'unzip()');
        \org\allbinary\logic\io\file\zip\ZipFileUtil::getInstance_0()->unzip_3($fullPath, $file, $fileName);
    }
    public function getItemFilePath_0() {
        $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getWeblisketSession_0()->getStoreName_0());
        $filePathData = \org\allbinary\logic\io\file\FilePathData::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
        $stringBuffer->append_1($storeFrontInterface->getCurrentHostNamePath_0());
        $stringBuffer->append_1($this->itemInterface->getCategory_0());
        $stringBuffer->appendchar_1($filePathData->SEPARATORCHAR);
        $stringBuffer->append_1($this->itemInterface->getId_0());
        $stringBuffer->appendchar_1($filePathData->SEPARATORCHAR);
        $stringBuffer->append_1($this->downloadableItem->getId_0());
        $stringBuffer->appendchar_1($filePathData->SEPARATORCHAR);
        return $stringBuffer->toString_0();
    }
    public function setRequestHashMap_1($requestHashMap) {
        $this->requestHashMap = $requestHashMap;
    }
    public function getRequestHashMap_0() {
        return $this->requestHashMap;
    }
    public function getDownloadableItem_0() {
        return $this->downloadableItem;
    }
}

\views\admin\inventory\download\DownloadableInventoryItemView::jclinit();

