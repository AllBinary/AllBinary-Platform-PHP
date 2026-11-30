<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class InventoryRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $basicItemData = null;
    public $itemInterface = null;
    public static $jci_InventoryRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_InventoryRequestHelper) {
            return;
        }
        self::$jci_InventoryRequestHelper = true;
    }

    public function initFields_InventoryRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }
    public function jinit_InventoryRequestHelper_2($propertiesHashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_InventoryRequestHelper();
        $inventoryTag = $propertiesHashMap->get_1(\admin\tags\AbTagData::$PARENT);
        $itemView = \admin\taghelpers\InventoryItemViewParentTagHelper::getInstance_0()->getInventoryItemView_1($inventoryTag);
        $this->itemInterface = $itemView->getItemInterface_0();
        return $this;
    }
    public function insert_0() {
        try {
            $dataMappingInterface = $this->getItemInterface_0();
            $values = $dataMappingInterface->toVector_0();
            \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0()->insert_1($values);
            $success = 'Successfully Added Product';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return $success;
        } catch (\Throwable $jxN71945) {
            $jcN71945 = \JR::caught($jxN71945);
            if (($jcN71945 instanceof \java\lang\Exception)) {
                $e = $jcN71945;
            $error = 'Failed to add item to Inventory';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insert()', $e);
            }
            return $error;
            } else {
                throw $jxN71945;
            }
        }
    }
    public function delete_0() {
        try {
            $dataMappingInterface = $this->getItemInterface_0();
            $id = $dataMappingInterface->getKey_0();
            \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0()->deleteWhere_2($this->basicItemData->ID, $id);
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Successfully Removed the item with ');
            $stringBuffer->append_1($this->basicItemData->ID);
            $stringBuffer->append_1('=');
            $stringBuffer->append_1($id);
            $stringBuffer->append_1(' from to the Inventory table');
            $success = $stringBuffer->toString_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, $this->tagStrings->DO_START_TAG);
            }
            return $success;
        } catch (\Throwable $jxN72480) {
            $jcN72480 = \JR::caught($jxN72480);
            if (($jcN72480 instanceof \java\lang\Exception)) {
                $e = $jcN72480;
            $error = 'Failed to remove item with from Inventory';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->tagStrings->DO_START_TAG, $e);
            }
            return $error;
            } else {
                throw $jxN72480;
            }
        }
    }
    public function update_0() {
        try {
            $this->delete_0();
            $this->insert_0();
            $success = 'Item Successfully Updated';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN73258) {
            $jcN73258 = \JR::caught($jxN73258);
            if (($jcN73258 instanceof \java\lang\Exception)) {
                $e = $jcN73258;
            $error = 'Failed To Update Item';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN73258;
            }
        }
    }
    public function getItemInterface_0() {
        return $this->itemInterface;
    }
}

\admin\taghelpers\InventoryRequestHelper::jclinit();

