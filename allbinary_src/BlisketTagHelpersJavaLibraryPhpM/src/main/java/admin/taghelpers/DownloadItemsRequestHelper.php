<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class DownloadItemsRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $downloadableItem = null;
    public static $jci_DownloadItemsRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_DownloadItemsRequestHelper) {
            return;
        }
        self::$jci_DownloadItemsRequestHelper = true;
    }

    public function initFields_DownloadItemsRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_DownloadItemsRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_DownloadItemsRequestHelper();
        $inventoryTag = $hashMap->get_1(\admin\tags\AbTagData::$PARENT);
        $inventoryItemViewParentTagHelper = \admin\taghelpers\InventoryItemViewParentTagHelper::getInstance_0();
        $downloadableInventoryItemView = $inventoryItemViewParentTagHelper->getDownloadableInventoryItemView_1($inventoryTag);
        $this->downloadableItem = $downloadableInventoryItemView->getDownloadableItem_0();
        return $this;
    }
    public function insert_0() {
        try {
            $vector = $this->downloadableItem->toVector_0();
            \org\allbinary\data\tables\user\commerce\inventory\item\downloads\DownloadItemsEntityFactory::getInstance_0()->getDownloadItemsEntityInstance_0()->insert_1($vector);
            $success = (('Successfully inserted ' . \JR::s($this->downloadableItem->getId_0())) . ' into downloaditems table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return $success;
        } catch (\Throwable $jxN72001) {
            $jcN72001 = \JR::caught($jxN72001);
            if (($jcN72001 instanceof \java\lang\Exception)) {
                $e = $jcN72001;
            $error = (('Failed to insert ' . \JR::s($this->downloadableItem->getId_0())) . ' into downloaditems table');
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'inserts()', $e);
            }
            return $error;
            } else {
                throw $jxN72001;
            }
        }
    }
    public function delete_0() {
        try {
            \org\allbinary\data\tables\user\commerce\inventory\item\downloads\DownloadItemsEntityFactory::getInstance_0()->getDownloadItemsEntityInstance_0()->delete_1($this->downloadableItem->getId_0());
            $success = 'Successfully deleted';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN72544) {
            $jcN72544 = \JR::caught($jxN72544);
            if (($jcN72544 instanceof \java\lang\Exception)) {
                $e = $jcN72544;
            $error = 'Failed to delete';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN72544;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'Update Successful';
            $values = $this->downloadableItem->toHashMap_0();
            \org\allbinary\data\tables\user\commerce\inventory\item\downloads\DownloadItemsEntityFactory::getInstance_0()->getDownloadItemsEntityInstance_0()->update_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3(((\JR::s($this->downloadableItem->getId_0()) . \JR::s(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE)) . \JR::s($success)), $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN72986) {
            $jcN72986 = \JR::caught($jxN72986);
            if (($jcN72986 instanceof \java\lang\Exception)) {
                $e = $jcN72986;
            $error = ('Failed to update: ' . \JR::s($this->downloadableItem->getId_0()));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN72986;
            }
        }
    }
}

\admin\taghelpers\DownloadItemsRequestHelper::jclinit();

