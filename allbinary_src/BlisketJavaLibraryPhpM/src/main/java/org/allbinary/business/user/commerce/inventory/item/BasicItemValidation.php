<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\inventory\item;

class BasicItemValidation extends \org\allbinary\logic\control\validate\Validation {
    public $logUtil = null;
    public $MAXWEIGHT = 0;
    public $MAXPRICE = 0;
    public $itemInterface = null;
    public static $jci_BasicItemValidation = false;

    public static function jclinit() {
        if (self::$jci_BasicItemValidation) {
            return;
        }
        self::$jci_BasicItemValidation = true;
    }

    public function initFields_BasicItemValidation() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->MAXWEIGHT = 14;
        $this->MAXPRICE = 14;
        return $this;
    }
    public function jinit_BasicItemValidation_1($itemInterface) {
        $this->jinit_Validation_0();
        $this->initFields_BasicItemValidation();
        $this->itemInterface = $itemInterface;
        return $this;
    }
    public function isValid_0() {
        try {
            if (((($this->itemInterface->getId_0() === null) || (\JS::length_0($this->itemInterface->getId_0()) < 1)) || (\JS::length_0($this->itemInterface->getId_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            if ((($this->itemInterface->getId_0() !== null) && (!$stringValidationUtil->isNumber_1($this->itemInterface->getId_0())))) {
                return false;
            }
            if (((($this->itemInterface->getNumber_0() === null) || (\JS::length_0($this->itemInterface->getNumber_0()) < 1)) || (\JS::length_0($this->itemInterface->getNumber_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            if ((($this->itemInterface->getNumber_0() !== null) && (!$stringValidationUtil->isNumber_1($this->itemInterface->getNumber_0())))) {
                return false;
            }
            if (((($this->itemInterface->getInBaskets_0() === null) || (\JS::length_0($this->itemInterface->getInBaskets_0()) < 1)) || (\JS::length_0($this->itemInterface->getInBaskets_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            if ((($this->itemInterface->getInBaskets_0() !== null) && (!$stringValidationUtil->isNumber_1($this->itemInterface->getInBaskets_0())))) {
                return false;
            }
            if (((($this->itemInterface->getWeight_0() === null) || (\JS::length_0($this->itemInterface->getWeight_0()) < 1)) || (\JS::length_0($this->itemInterface->getWeight_0()) > $this->MAXWEIGHT))) {
                return false;
            }
            if ((($this->itemInterface->getWeight_0() !== null) && (!$stringValidationUtil->isNumber_1($this->itemInterface->getWeight_0())))) {
                return false;
            }
            if (((($this->itemInterface->getEnabled_0() === null) || (\JS::length_0($this->itemInterface->getEnabled_0()) < 1)) || (\JS::length_0($this->itemInterface->getEnabled_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->itemInterface->getNewOrUsed_0() === null) || (\JS::length_0($this->itemInterface->getNewOrUsed_0()) < 1)) || (\JS::length_0($this->itemInterface->getNewOrUsed_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->itemInterface->getSummary_0() === null) || (\JS::length_0($this->itemInterface->getSummary_0()) < 1)) || (\JS::length_0($this->itemInterface->getSummary_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->itemInterface->getDescription_0() === null) || (\JS::length_0($this->itemInterface->getDescription_0()) < 1)) || (\JS::length_0($this->itemInterface->getDescription_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                return false;
            }
            if (((($this->itemInterface->getKeywords_0() === null) || (\JS::length_0($this->itemInterface->getKeywords_0()) < 1)) || (\JS::length_0($this->itemInterface->getKeywords_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->itemInterface->getCategory_0() === null) || (\JS::length_0($this->itemInterface->getCategory_0()) < 1)) || (\JS::length_0($this->itemInterface->getCategory_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if (((($this->itemInterface->getType_0() === null) || (\JS::length_0($this->itemInterface->getType_0()) < 1)) || (\JS::length_0($this->itemInterface->getType_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                return false;
            }
            if ((($this->itemInterface->getPrice_0() === null) || (!$this->itemInterface->getPrice_0()->isValid_0()))) {
                return false;
            }
            if (((($this->itemInterface->getCustoms_0() === null) || (\JS::length_0($this->itemInterface->getCustoms_0()) < 1)) || (\JS::length_0($this->itemInterface->getCustoms_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            if (((($this->itemInterface->getDownloads_0() === null) || (\JS::length_0($this->itemInterface->getDownloads_0()) < 1)) || (\JS::length_0($this->itemInterface->getDownloads_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            if (((($this->itemInterface->getGroups_0() === null) || (\JS::length_0($this->itemInterface->getGroups_0()) < 1)) || (\JS::length_0($this->itemInterface->getGroups_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            if (((($this->itemInterface->getOptions_0() === null) || (\JS::length_0($this->itemInterface->getOptions_0()) < 1)) || (\JS::length_0($this->itemInterface->getOptions_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            if (((($this->itemInterface->getPermissions_0() === null) || (\JS::length_0($this->itemInterface->getPermissions_0()) < 1)) || (\JS::length_0($this->itemInterface->getPermissions_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            if (((($this->itemInterface->getSpecials_0() === null) || (\JS::length_0($this->itemInterface->getSpecials_0()) < 1)) || (\JS::length_0($this->itemInterface->getSpecials_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                return false;
            }
            return true;
        } catch (\Throwable $jxN70086) {
            $jcN70086 = \JR::caught($jxN70086);
            if (($jcN70086 instanceof \java\lang\Exception)) {
                $e = $jcN70086;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to validate form', $this, $this->commonStrings->IS_VALID, $e);
            }
            return false;
            } else {
                throw $jxN70086;
            }
        }
    }
    public function validationInfo_0() {
        try {
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if (((($this->itemInterface->getId_0() === null) || (\JS::length_0($this->itemInterface->getId_0()) < 1)) || (\JS::length_0($this->itemInterface->getId_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Id is invalid. Must be number < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            $stringValidationUtil = \org\allbinary\logic\string\StringValidationUtil::getInstance_0();
            if ((($this->itemInterface->getId_0() !== null) && (!$stringValidationUtil->isNumber_1($this->itemInterface->getId_0())))) {
                $stringBuffer->append_1('Id is invalid. Must be > 0.<br />');
            }
            if (((($this->itemInterface->getNumber_0() === null) || (\JS::length_0($this->itemInterface->getNumber_0()) < 1)) || (\JS::length_0($this->itemInterface->getNumber_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Number of items is invalid. Must be number < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            if ((($this->itemInterface->getNumber_0() !== null) && (!$stringValidationUtil->isNumber_1($this->itemInterface->getNumber_0())))) {
                $stringBuffer->append_1('Number of items value is not a valid number.<br />');
            }
            if (((($this->itemInterface->getInBaskets_0() === null) || (\JS::length_0($this->itemInterface->getInBaskets_0()) < 1)) || (\JS::length_0($this->itemInterface->getInBaskets_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Number in baskets is invalid. Must be < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            if ((($this->itemInterface->getInBaskets_0() !== null) && (!$stringValidationUtil->isNumber_1($this->itemInterface->getInBaskets_0())))) {
                $stringBuffer->append_1('In Baskets value is not a valid number.<br />');
            }
            if (((($this->itemInterface->getWeight_0() === null) || (\JS::length_0($this->itemInterface->getWeight_0()) < 1)) || (\JS::length_0($this->itemInterface->getWeight_0()) > $this->MAXWEIGHT))) {
                $stringBuffer->append_1((('Weight value is invalid. Must be < ' . ($this->MAXWEIGHT)) . ' and > 0 digits.<br />'));
            }
            if ((($this->itemInterface->getWeight_0() !== null) && (!$stringValidationUtil->isNumber_1($this->itemInterface->getWeight_0())))) {
                $stringBuffer->append_1('Weight value is not a valid number.<br />');
            }
            if (((($this->itemInterface->getEnabled_0() === null) || (\JS::length_0($this->itemInterface->getEnabled_0()) < 1)) || (\JS::length_0($this->itemInterface->getEnabled_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1((('For Sale value is invalid. Must be < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING)) . ' and > 0 characters long.<br />'));
            }
            if (((($this->itemInterface->getNewOrUsed_0() === null) || (\JS::length_0($this->itemInterface->getNewOrUsed_0()) < 1)) || (\JS::length_0($this->itemInterface->getNewOrUsed_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1((('New Or Used value is invalid. Must be < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING)) . ' and > 0 characters long.<br />'));
            }
            if (((($this->itemInterface->getSummary_0() === null) || (\JS::length_0($this->itemInterface->getSummary_0()) < 1)) || (\JS::length_0($this->itemInterface->getSummary_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1((('Summary value is invalid. Must be < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING)) . ' and > 0 characters long.<br />'));
            }
            if (((($this->itemInterface->getDescription_0() === null) || (\JS::length_0($this->itemInterface->getDescription_0()) < 1)) || (\JS::length_0($this->itemInterface->getDescription_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB))) {
                $stringBuffer->append_1((('Description value is invalid. Must be < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXBLOB)) . ' and > 0 characters long.<br />'));
            }
            if (((($this->itemInterface->getKeywords_0() === null) || (\JS::length_0($this->itemInterface->getKeywords_0()) < 1)) || (\JS::length_0($this->itemInterface->getKeywords_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1((('Keywords value is invalid. Must be < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING)) . ' and > 0 characters long.<br />'));
            }
            if (((($this->itemInterface->getCategory_0() === null) || (\JS::length_0($this->itemInterface->getCategory_0()) < 1)) || (\JS::length_0($this->itemInterface->getCategory_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1((('Category value is invalid. Must be < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING)) . ' and > 0 characters long.<br />'));
            }
            if (((($this->itemInterface->getType_0() === null) || (\JS::length_0($this->itemInterface->getType_0()) < 1)) || (\JS::length_0($this->itemInterface->getType_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING))) {
                $stringBuffer->append_1((('Type value is invalid. Must be < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXSTRING)) . ' and > 0 characters long.<br />'));
            }
            if ((($this->itemInterface->getPrice_0() === null) || (!$this->itemInterface->getPrice_0()->isValid_0()))) {
                $stringBuffer->append_1((('Price value is invalid. Must be < ' . ($this->MAXPRICE)) . ' and > 0 in length.<br />'));
            }
            if (((($this->itemInterface->getCustoms_0() === null) || (\JS::length_0($this->itemInterface->getCustoms_0()) < 1)) || (\JS::length_0($this->itemInterface->getCustoms_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Custom items value is invalid. Must be number < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            if (((($this->itemInterface->getDownloads_0() === null) || (\JS::length_0($this->itemInterface->getDownloads_0()) < 1)) || (\JS::length_0($this->itemInterface->getDownloads_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Downloadable item value is invalid. Must be number < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            if (((($this->itemInterface->getGroups_0() === null) || (\JS::length_0($this->itemInterface->getGroups_0()) < 1)) || (\JS::length_0($this->itemInterface->getGroups_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Group item value is invalid. Must be number < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            if (((($this->itemInterface->getOptions_0() === null) || (\JS::length_0($this->itemInterface->getOptions_0()) < 1)) || (\JS::length_0($this->itemInterface->getOptions_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Option item value is invalid. Must be number < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            if (((($this->itemInterface->getPermissions_0() === null) || (\JS::length_0($this->itemInterface->getPermissions_0()) < 1)) || (\JS::length_0($this->itemInterface->getPermissions_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Permission item value is invalid. Must be number < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            if (((($this->itemInterface->getSpecials_0() === null) || (\JS::length_0($this->itemInterface->getSpecials_0()) < 1)) || (\JS::length_0($this->itemInterface->getSpecials_0()) > \org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM))) {
                $stringBuffer->append_1((('Special item value is invalid. Must be number < ' . (\org\allbinary\logic\communication\sql\AbSqlData::$MAXNUM)) . ' and > 0 digits.<br />'));
            }
            return $stringBuffer->toString_0();
        } catch (\Throwable $jxN73474) {
            $jcN73474 = \JR::caught($jxN73474);
            if (($jcN73474 instanceof \java\lang\Exception)) {
                $e = $jcN73474;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4('Failed to generate validation error info', $this, 'validationInfo()', $e);
            }
            return 'Error Validating Form';
            } else {
                throw $jxN73474;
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

\org\allbinary\business\user\commerce\inventory\item\BasicItemValidation::jclinit();

