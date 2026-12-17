<?php
// Generated Code Do Not Modify
namespace taghelpers\transform\info;

class TransformInfoRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $transformInfoInterface = null;
    public static $jci_TransformInfoRequestHelper = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoRequestHelper) {
            return;
        }
        self::$jci_TransformInfoRequestHelper = true;
    }

    public function initFields_TransformInfoRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoRequestHelper_2($propertiesHashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_TransformInfoRequestHelper();
        $this->transformInfoInterface = (new \org\allbinary\logic\visual\transform\info\TransformInfoHttpStoreNoManipulation())->jinit_TransformInfoHttpStoreNoManipulation_2($propertiesHashMap, $pageContext);
        return $this;
    }
    public function update_0() {
        try {
            $success = 'Updated Successfully';
            $hashMapData = $this->transformInfoInterface->toHashMap_0();
            \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0()->update_1($hashMapData);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN70910) {
            $jcN70910 = \JR::caught($jxN70910);
            if (($jcN70910 instanceof \java\lang\Exception)) {
                $e = $jcN70910;
            $error = 'Failed to update storefronts table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN70910;
            }
        }
    }
    public function insert_0() {
        try {
            $success = 'Added TransformInfo Successfully';
            $values = $this->transformInfoInterface->toVector_0();
            \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0()->insert_1($values);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return $success;
        } catch (\Throwable $jxN71379) {
            $jcN71379 = \JR::caught($jxN71379);
            if (($jcN71379 instanceof \java\lang\Exception)) {
                $e = $jcN71379;
            $error = 'Failed to add storefronts table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insert()', $e);
            }
            return $error;
            } else {
                throw $jxN71379;
            }
        }
    }
    public function delete_0() {
        try {
            $success = 'Delete Successfully';
            \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0()->delete_1($this->transformInfoInterface->getKey_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN71848) {
            $jcN71848 = \JR::caught($jxN71848);
            if (($jcN71848 instanceof \java\lang\Exception)) {
                $e = $jcN71848;
            $error = 'Failed to delete storefronts table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
            }
            return $error;
            } else {
                throw $jxN71848;
            }
        }
    }
}

\taghelpers\transform\info\TransformInfoRequestHelper::jclinit();

