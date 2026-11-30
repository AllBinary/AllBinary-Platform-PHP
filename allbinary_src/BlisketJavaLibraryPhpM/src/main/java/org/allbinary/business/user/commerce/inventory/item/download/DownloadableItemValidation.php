<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item\download;

class DownloadableItemValidation extends \org\allbinary\logic\control\validate\Validation {
    public $logUtil = null;
    public $downloadableItem = null;
    public static $jci_DownloadableItemValidation = false;

    public static function jclinit() {
        if (self::$jci_DownloadableItemValidation) {
            return;
        }
        self::$jci_DownloadableItemValidation = true;
    }

    public function initFields_DownloadableItemValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_DownloadableItemValidation_1($downloadableItem) {
        $this->jinit_Validation_0();
        $this->initFields_DownloadableItemValidation();
        $this->downloadableItem = $downloadableItem;
        return $this;
    }
    public function isValid_0() {
        try {
            if (((($this->downloadableItem->getId_0() === null) || (\JS::length_0($this->downloadableItem->getId_0()) < 1)) || (\JS::length_0($this->downloadableItem->getId_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            if ((($this->downloadableItem->getId_0() !== null) && (!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($this->downloadableItem->getId_0())))) {
                return false;
            }
            if (((($this->downloadableItem->getSystem_0() === null) || (\JS::length_0($this->downloadableItem->getSystem_0()) < 1)) || (\JS::length_0($this->downloadableItem->getSystem_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->downloadableItem->getPlatform_0() === null) || (\JS::length_0($this->downloadableItem->getPlatform_0()) < 1)) || (\JS::length_0($this->downloadableItem->getPlatform_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->downloadableItem->getSpecialName_0() === null) || (\JS::length_0($this->downloadableItem->getSpecialName_0()) < 0)) || (\JS::length_0($this->downloadableItem->getSpecialName_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->downloadableItem->getVersion_0() === null) || (\JS::length_0($this->downloadableItem->getVersion_0()) < 1)) || (\JS::length_0($this->downloadableItem->getVersion_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->downloadableItem->getChanges_0() === null) || (\JS::length_0($this->downloadableItem->getChanges_0()) < 1)) || (\JS::length_0($this->downloadableItem->getChanges_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                return false;
            }
            if (($this->downloadableItem->getSize_0() === null)) {
                return false;
            } else {
                $size = \JV::toString_0($this->downloadableItem->getSize_0());
                if (((\JS::length_0($size) < 1) || (\JS::length_0($size) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                    return false;
                }
            }
            if (($this->downloadableItem->getValidTime_0() === null)) {
                return false;
            } else {
                $size = \JV::toString_0($this->downloadableItem->getValidTime_0());
                if (((\JS::length_0($size) < 1) || (\JS::length_0($size) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                    return false;
                }
            }
            if (($this->downloadableItem->getRetries_0() === null)) {
                return false;
            } else {
                $size = \JS::toString_0($this->downloadableItem->getRetries_0());
                if (((\JS::length_0($size) < 1) || (\JS::length_0($size) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                    return false;
                }
            }
            return true;
        } catch (\Throwable $jxN69767) {
            $jcN69767 = \JR::caught($jxN69767);
            if (($jcN69767 instanceof \java\lang\Exception)) {
                $e = $jcN69767;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN69767;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if (((($this->downloadableItem->getId_0() === null) || (\JS::length_0($this->downloadableItem->getId_0()) < 1)) || (\JS::length_0($this->downloadableItem->getId_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1('Id is invalid. Must be number < ');
                $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM);
                $stringBuffer->append_1(' and > 0 digits.<br/>');
            }
            if ((($this->downloadableItem->getId_0() !== null) && (!\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isNumber_1($this->downloadableItem->getId_0())))) {
                $stringBuffer->append_1('Id is invalid. Must be > 0.<br/>');
            }
            if (((($this->downloadableItem->getSystem_0() === null) || (\JS::length_0($this->downloadableItem->getSystem_0()) < 1)) || (\JS::length_0($this->downloadableItem->getSystem_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1('System value is invalid. Must be < ');
                $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING);
                $stringBuffer->append_1(' and > 0 characters long.<br/>');
            }
            if (((($this->downloadableItem->getPlatform_0() === null) || (\JS::length_0($this->downloadableItem->getPlatform_0()) < 1)) || (\JS::length_0($this->downloadableItem->getPlatform_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1('Platform value is invalid. Must be < ');
                $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING);
                $stringBuffer->append_1(' and > 0 characters long.<br/>');
            }
            if (((($this->downloadableItem->getSpecialName_0() === null) || (\JS::length_0($this->downloadableItem->getSpecialName_0()) < 0)) || (\JS::length_0($this->downloadableItem->getSpecialName_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1('Special Name value is invalid. Must be < ');
                $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING);
                $stringBuffer->append_1(' and > 0 characters long.<br/>');
            }
            if (((($this->downloadableItem->getVersion_0() === null) || (\JS::length_0($this->downloadableItem->getVersion_0()) < 1)) || (\JS::length_0($this->downloadableItem->getVersion_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1('Version value is invalid. Must be < ');
                $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING);
                $stringBuffer->append_1(' and > 0 characters long.<br/>');
            }
            if (((($this->downloadableItem->getChanges_0() === null) || (\JS::length_0($this->downloadableItem->getChanges_0()) < 0)) || (\JS::length_0($this->downloadableItem->getChanges_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $stringBuffer->append_1('Changes value is invalid. Must be < ');
                $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB);
                $stringBuffer->append_1(' and >= 0 characters long.<br/>');
            }
            if (($this->downloadableItem->getSize_0() === null)) {
                $stringBuffer->append_1('File Size is null');
            } else {
                $size = \JV::toString_0($this->downloadableItem->getSize_0());
                if (((\JS::length_0($size) < 1) || (\JS::length_0($size) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                    $stringBuffer->append_1('File Size is invalid. Must be number < ');
                    $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM);
                    $stringBuffer->append_1(' and > 0 digits.<br/>');
                }
            }
            if (($this->downloadableItem->getValidTime_0() === null)) {
                $stringBuffer->append_1('Valid Time is null');
            } else {
                $size = \JV::toString_0($this->downloadableItem->getValidTime_0());
                if (((\JS::length_0($size) < 1) || (\JS::length_0($size) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                    $stringBuffer->append_1('Valid Time is invalid. Must be number < ');
                    $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM);
                    $stringBuffer->append_1(' and > 0 digits.<br/>');
                }
            }
            if (($this->downloadableItem->getRetries_0() === null)) {
                $stringBuffer->append_1('Retries is null');
            } else {
                $size = \JS::toString_0($this->downloadableItem->getRetries_0());
                if (((\JS::length_0($size) < 1) || (\JS::length_0($size) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                    $stringBuffer->append_1('Retries is invalid. Must be number < ');
                    $stringBuffer->appendint_1(\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM);
                    $stringBuffer->append_1(' and > 0 digits.<br/>');
                }
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN71683) {
            $jcN71683 = \JR::caught($jxN71683);
            if (($jcN71683 instanceof \java\lang\Exception)) {
                $e = $jcN71683;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN71683;
            }
        }
    }
    public function toValidationInfoDoc_0() {
        return null;
    }
    public function toValidationInfoNode_1($document) {
        return null;
    }
}

\org\allbinary\business\user\commerce\inventory\item\download\DownloadableItemValidation::jclinit();

