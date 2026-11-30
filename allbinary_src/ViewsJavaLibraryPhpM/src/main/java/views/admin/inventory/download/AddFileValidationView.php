<?php
// Generated Code Do Not Modify
namespace views\admin\inventory\download;

class AddFileValidationView extends \views\admin\inventory\download\DownloadableInventoryItemView implements \org\allbinary\logic\control\validate\ValidationComponentInterface {
    public $logUtil = null;
    public $basicItemData = null;
    public static $jci_AddFileValidationView = false;
    public static $ADDPRODUCT = 'Finish';
    public static $ADDANOTHERDOWNLOADABLE = 'Add Another';

    public static function jclinit() {
        if (self::$jci_AddFileValidationView) {
            return;
        }
        self::$jci_AddFileValidationView = true;
    }

    public function initFields_AddFileValidationView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }
    public function jinit_AddFileValidationView_1($transformInfoInterface) {
        $this->jinit_DownloadableInventoryItemView_1($transformInfoInterface);
        $this->initFields_AddFileValidationView();
        return $this;
    }
    public function isValid_0() {
        try {
            $command = $this->getRequestHashMap_0()->get_1(\org\allbinary\globals\GLOBALS2::$ADMINCOMMAND);
            if ((\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($command) || (((\JS::compareTo_1($command, self::$ADDPRODUCT) != 0) && (\JS::compareTo_1($command, self::$ADDANOTHERDOWNLOADABLE) != 0))))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3(('Invalid AdminCommand=' . \JR::s($command)), $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            try {
                $inventoryEntity = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0();
                $this->itemInterface = $inventoryEntity->getItem_1($this->id);
            } catch (\Throwable $jxN78472) {
                $jcN78472 = \JR::caught($jxN78472);
                if (($jcN78472 instanceof \org\allbinary\business\user\commerce\money\MoneyException)) {
                    $e = $jcN78472;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->put_4('Existing Item With MoneyException', $this, $this->commonStrings->IS_VALID, $e);
                }
                } else {
                    throw $jxN78472;
                }
            }
            if (($this->itemInterface === null)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('Item Does Not Exist', $this, $this->commonStrings->IS_VALID);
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
            $fullCategory = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0())->append_1($storeFrontInterface->getCurrentHostNamePath_0())->append_1($this->itemInterface->getCategory_0())->toString_0();
            $categoryFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($fullCategory);
            if ((!$categoryFile->isDirectory_0())) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3(('Category Does Not Exist: ' . \JR::s($fullCategory)), $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            $downloadableFileObject = $this->getRequestHashMap_0()->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$FILE);
            if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($downloadableFileObject)) {
                $fileItem = $downloadableFileObject;
                $fileName = $fileItem->getName_0();
                $size = $fileItem->getSize_0();
                \org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::log_1($fileItem);
                if ((\JR::same($this->isValid_2($fileName, $size), false))) {
                    return false;
                } else {
                    $this->processFile_1($fileItem);
                    $this->getRequestHashMap_0()->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$SIZE, \java\lang\Long::toString_1($size));
                }
            } else {
                $this->getRequestHashMap_0()->remove_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$FILE);
            }
            $licenseFileObject = $this->getRequestHashMap_0()->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$LICENSE_FILE);
            if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($licenseFileObject)) {
                $fileItem = $licenseFileObject;
                $fileName = $fileItem->getName_0();
                $size = $fileItem->getSize_0();
                \org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::log_1($fileItem);
                if ((\JR::same($this->isValid_2($fileName, $size), false))) {
                } else {
                    $this->processFile_1($fileItem);
                }
            } else {
                $this->getRequestHashMap_0()->remove_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$LICENSE_FILE);
            }
            $extraFilesObject = $this->getRequestHashMap_0()->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$EXTRA_FILES);
            if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($extraFilesObject)) {
                $fileItem = $extraFilesObject;
                $fileName = $fileItem->getName_0();
                $size = $fileItem->getSize_0();
                \org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::log_1($fileItem);
                if ((\JR::same($this->isValid_2($fileName, $size), false))) {
                } else {
                    $this->processFile_1($fileItem);
                    $this->unzip_1($fileItem);
                }
            } else {
                $this->getRequestHashMap_0()->remove_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$EXTRA_FILES);
            }
            $hashMap = $this->getRequestHashMap_0();
            $hashMap->put_2($this->basicItemData->ID, $this->itemInterface->getId_0());
            $licenseObject = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$LICENSE_FILE);
            if (($licenseObject !== null)) {
                $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$LICENSE_FILE, ($licenseObject)->getName_0());
            } else {
                $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$LICENSE_FILE, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            }
            $fileObject = $hashMap->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$FILE);
            if (($fileObject !== null)) {
                $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$FILE, ($fileObject)->getName_0());
            } else {
                $hashMap->put_2(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$FILE, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            }
            $this->downloadableItem = (new \org\allbinary\business\user\commerce\inventory\item\download\DownloadableItem())->jinit_DownloadableItem_1($hashMap);
            $downloadableItemValidation = (new \org\allbinary\business\user\commerce\inventory\item\download\DownloadableItemValidation())->jinit_DownloadableItemValidation_1($this->downloadableItem);
            if ((\JR::same($downloadableItemValidation->isValid_0(), false))) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3('DownloadableItem is not valid', $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
            return true;
        } catch (\Throwable $jxN78100) {
            $jcN78100 = \JR::caught($jxN78100);
            if (($jcN78100 instanceof \java\lang\Exception)) {
                $e = $jcN78100;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Exception in validation', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN78100;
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
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $command = $this->getRequestHashMap_0()->get_1(\org\allbinary\globals\GLOBALS2::$ADMINCOMMAND);
            if ((\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($command) || (((\JS::compareTo_1($command, self::$ADDPRODUCT) != 0) && (\JS::compareTo_1($command, self::$ADDANOTHERDOWNLOADABLE) != 0))))) {
                return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            }
            if (($this->itemInterface === null)) {
                $ITEM_NOT_FOUND = 'Item Does Not Exist';
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $this->logUtil->putF_3($ITEM_NOT_FOUND, $this, 'validationInfo()');
                }
                return $ITEM_NOT_FOUND;
            }
            $basicItemValidation = (new \org\allbinary\business\user\commerce\inventory\item\BasicItemValidation())->jinit_BasicItemValidation_1($this->itemInterface);
            if ((\JR::same($basicItemValidation->isValid_0(), false))) {
                $stringBuffer->append_1($basicItemValidation->validationInfo_0());
                $stringBuffer->append_1('<br/>');
            }
            $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($this->getWeblisketSession_0()->getStoreName_0());
            $fullCategory = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0())->append_1($storeFrontInterface->getCurrentHostNamePath_0())->append_1($this->itemInterface->getCategory_0())->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Category: ' . \JR::s($fullCategory)), $this, 'validationInfo()');
            }
            $categoryFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($fullCategory);
            if ((!$categoryFile->isDirectory_0())) {
                $stringBuffer->append_1('Category ');
                $stringBuffer->append_1($this->itemInterface->getCategory_0());
                $stringBuffer->append_1(' does not exist.');
                $stringBuffer->append_1('<br />');
            }
            $downloadableFileObject = $this->getRequestHashMap_0()->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$FILE);
            if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($downloadableFileObject)) {
                $fileItem = $downloadableFileObject;
                $fileName = $fileItem->getName_0();
                $size = $fileItem->getSize_0();
                $this->validationInfo_3($stringBuffer, $fileName, $size);
            } else {
                $stringBuffer->append_1('Download File Missing');
                $stringBuffer->append_1('<br/>');
            }
            $licenseFileObject = $this->getRequestHashMap_0()->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$LICENSE_FILE);
            if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($licenseFileObject)) {
                $fileItem = $licenseFileObject;
                $fileName = $fileItem->getName_0();
                $size = $fileItem->getSize_0();
                $this->validationInfo_3($stringBuffer, $fileName, $size);
            } else {
            }
            $extraFilesObject = $this->getRequestHashMap_0()->get_1(\org\allbinary\business\user\commerce\inventory\item\download\DownloadItemData::$EXTRA_FILES);
            if (\org\allbinary\logic\communication\http\file\upload\HttpFileUploadUtil::getInstance_0()->isValid_1($extraFilesObject)) {
                $fileItem = $extraFilesObject;
                $fileName = $fileItem->getName_0();
                $size = $fileItem->getSize_0();
                $this->validationInfo_3($stringBuffer, $fileName, $size);
            } else {
            }
            if (($this->downloadableItem !== null)) {
                $downloadableItemValidation = (new \org\allbinary\business\user\commerce\inventory\item\download\DownloadableItemValidation())->jinit_DownloadableItemValidation_1($this->downloadableItem);
                if ((\JR::same($downloadableItemValidation->isValid_0(), false))) {
                    $log = $downloadableItemValidation->validationInfo_0();
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                        $this->logUtil->putF_3($log, $this, $this->commonStrings->IS_VALID);
                    }
                    $stringBuffer->append_1($log);
                    $stringBuffer->append_1('<br/>');
                }
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN82051) {
            $jcN82051 = \JR::caught($jxN82051);
            if (($jcN82051 instanceof \java\lang\Exception)) {
                $e = $jcN82051;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Getting Validation Info';
            } else {
                throw $jxN82051;
            }
        }
    }
    public function isValid_2($fileName, $size) {
        $fileData = \org\allbinary\logic\io\file\FileData::getInstance_0();
        if (($size > $fileData->MINDOWNLOADABLEFILESIZE)) {
            if (($size < $fileData->MAXDOWNLOADABLEFILESIZE)) {
                if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($fileName, $fileData->MINLEN, $fileData->MAXLEN))) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                        $stringBuffer->append_1('File name is not valid: ');
                        $stringBuffer->append_1($fileName);
                        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
                    }
                    return false;
                } else {
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                    $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                    $stringBuffer->append_1('File Size To Large: ');
                    $stringBuffer->appendlong_1($size);
                    $stringBuffer->append_1('>');
                    $stringBuffer->appendint_1($fileData->MAXDOWNLOADABLEFILESIZE);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
                }
                return false;
            }
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
                $stringBuffer->append_1('File Size To Small: ');
                $stringBuffer->appendlong_1($size);
                $stringBuffer->append_1('>');
                $stringBuffer->appendint_1($fileData->MINDOWNLOADABLEFILESIZE);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, $this->commonStrings->IS_VALID);
            }
            return false;
        }
        return true;
    }
    public function validationInfo_3($stringBuffer, $fileName, $size) {
        $fileData = \org\allbinary\logic\io\file\FileData::getInstance_0();
        if (($size > $fileData->MINDOWNLOADABLEFILESIZE)) {
            if (($size < $fileData->MAXDOWNLOADABLEFILESIZE)) {
                if ((!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isValidRequired_3($fileName, $fileData->MINLEN, $fileData->MAXLEN))) {
                    $stringBuffer->append_1('File Name must be more than ');
                    $stringBuffer->appendint_1($fileData->MINLEN);
                    $stringBuffer->append_1(' and less than ');
                    $stringBuffer->appendint_1($fileData->MAXLEN);
                    $stringBuffer->append_1(' characters in length: ');
                    $stringBuffer->append_1($fileName);
                    $stringBuffer->append_1('<br/>');
                } else {
                }
            } else {
                $stringBuffer->append_1('File Is Not The Right Size. ');
                $stringBuffer->appendint_1($fileData->MINDOWNLOADABLEFILESIZE);
                $stringBuffer->append_1('< >');
                $stringBuffer->appendint_1($fileData->MAXDOWNLOADABLEFILESIZE);
                $stringBuffer->append_1('<br/>');
            }
        }
    }
    public function getTransformInfoInterface_0() {
        return parent::getTransformInfoInterface_0();
    }
}

\views\admin\inventory\download\AddFileValidationView::jclinit();

