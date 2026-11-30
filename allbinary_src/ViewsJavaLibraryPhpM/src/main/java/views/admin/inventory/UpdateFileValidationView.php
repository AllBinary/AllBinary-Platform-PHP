<?php
// Generated Code Do Not Modify
namespace views\admin\inventory;

class UpdateFileValidationView extends \views\admin\inventory\InventoryItemView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public static $jci_UpdateFileValidationView = false;
    public static $UPDATEPRODUCT = null;

    public static function jclinit() {
        if (self::$jci_UpdateFileValidationView) {
            return;
        }
        self::$jci_UpdateFileValidationView = true;
        self::$UPDATEPRODUCT = \org\allbinary\string\CommonStrings::getInstance_0()->UPDATE;
    }

    public function initFields_UpdateFileValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UpdateFileValidationView_1($transformInfoInterface) {
        $this->jinit_InventoryItemView_1($transformInfoInterface);
        $this->initFields_UpdateFileValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $command = $this->getRequestHashMap_0()->get_1(\org\allbinary\globals\GLOBALS2::$ADMINCOMMAND);
            if ((($command === null) || (\JS::compareTo_1($command, self::$UPDATEPRODUCT) != 0))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3(('Invalid AdminCommand=' . \JR::s($command)), $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            if ((\JR::same((new \org\allbinary\business\user\commerce\inventory\item\BasicItemValidation())->jinit_BasicItemValidation_1($this->itemInterface)->isValid_0(), false))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('BasicItem is not valid', $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getWeblisketSession_0()->getStoreName_0());
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
            $stringBuffer->append_1($storeFrontInterface->getCurrentHostNamePath_0());
            $stringBuffer->append_1($this->itemInterface->getCategory_0());
            $fullCategory = $stringBuffer->toString_0();
            $categoryFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($fullCategory);
            if ((!$categoryFile->isDirectory_0())) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3(('Category Does Not Exist: ' . \JR::s($fullCategory)), $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            $inventoryEntity = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0();
            if (($inventoryEntity->getItem_1($this->itemInterface->getId_0()) === null)) {
                return false;
            }
            $anyType = $this->getRequestHashMap_0()->get_1($this->basicItemData->IMAGE);
            if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($anyType)) {
                $fileItem = $anyType;
                $size = $fileItem->getSize_0();
                $fileName = $fileItem->getName_0();
                \org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::log_1($fileItem);
                if ((\JR::same($this->isValid_2($fileName, $size), false))) {
                    return false;
                }
            }
            return true;
        } catch (\Throwable $jxN77572) {
            $jcN77572 = \JR::caught($jxN77572);
            if (($jcN77572 instanceof \java\lang\Exception)) {
                $e = $jcN77572;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->put_4('Exception in validation', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN77572;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
    public function validationInfo_0() {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $command = $this->getRequestHashMap_0()->get_1(\org\allbinary\globals\GLOBALS2::$ADMINCOMMAND);
        if ((($command === null) || (\JS::compareTo_1($command, self::$UPDATEPRODUCT) != 0))) {
            return \org\allbinary\string\CommonSeps::getInstance_0()->SPACE;
        }
        $stringBuffer->append_1((new \org\allbinary\business\user\commerce\inventory\item\BasicItemValidation())->jinit_BasicItemValidation_1($this->itemInterface)->validationInfo_0());
        $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getWeblisketSession_0()->getStoreName_0());
        $fullCategory = ((\JR::str(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::s($storeFrontInterface->getCurrentHostNamePath_0())) . \JR::s($this->itemInterface->getCategory_0()));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('Category: ' . \JR::s($fullCategory)), $this, 'validationInfo()');
        }
        try {
            if ((\org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0()->getItem_1($this->itemInterface->getId_0()) === null)) {
                $stringBuffer->append_1('Item does not exist.<br>');
            }
        } catch (\Throwable $jxN79946) {
            $jcN79946 = \JR::caught($jxN79946);
            if (($jcN79946 instanceof \org\allbinary\business\user\commerce\money\MoneyException)) {
                $e = $jcN79946;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3('Existing Item With MoneyException', $this, 'validationInfo()');
            }
            } else {
                throw $jxN79946;
            }
        }
        $anyType = $this->getRequestHashMap_0()->get_1($this->basicItemData->IMAGE);
        if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($anyType)) {
            $fileItem = $anyType;
            $size = $fileItem->getSize_0();
            $fileName = $fileItem->getName_0();
            $fileItemFieldName = $fileItem->getFieldName_0();
            $this->validationInfo_4($stringBuffer, $fileName, $fileItemFieldName, $size);
        }
        return $stringBuffer->toString_0();
    }
    public function isValid_2($fileName, $size) {
        $fileData = \org\allbinary\logic\io\file\FileData::getInstance_0();
        if (($size > $fileData->MINIMAGEFILESIZE)) {
            if (($size < $fileData->MAXIMAGEFILESIZE)) {
                if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($fileName, $fileData->MINLEN, $fileData->MAXLEN))) {
                    return false;
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('File Size To Large: ');
                    $stringBuffer->appendlong_1($size);
                    $stringBuffer->append_1('>');
                    $stringBuffer->appendint_1($fileData->MAXIMAGEFILESIZE);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            $this->processImageFiles_0();
        }
        return true;
    }
    public function validationInfo_4($stringBuffer, $fileName, $fileItemFieldName, $size) {
        $fileData = \org\allbinary\logic\io\file\FileData::getInstance_0();
        if (($size > $fileData->MINIMAGEFILESIZE)) {
            if ((\JS::compareTo_1($fileItemFieldName, $this->basicItemData->IMAGE) == 0)) {
                if (($size < $fileData->MAXIMAGEFILESIZE)) {
                    if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($fileName, $fileData->MINLEN, $fileData->MAXLEN))) {
                        $stringBuffer->append_1('FileName must be >');
                        $stringBuffer->appendint_1($fileData->MINLEN);
                        $stringBuffer->append_1('and <');
                        $stringBuffer->appendint_1($fileData->MAXLEN);
                        $stringBuffer->append_1('<br />');
                    }
                } else {
                    $stringBuffer->append_1('Image File Is Not The Right Size. ');
                    $stringBuffer->appendint_1($fileData->MINIMAGEFILESIZE);
                    $stringBuffer->append_1('< > ');
                    $stringBuffer->appendint_1($fileData->MAXIMAGEFILESIZE);
                    $stringBuffer->append_1('<br />');
                }
            }
        }
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\inventory\UpdateFileValidationView::jclinit();

