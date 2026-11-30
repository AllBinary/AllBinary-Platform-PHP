<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\info;

class TransformInfoBasic extends \org\allbinary\business\context\AbContext implements \org\allbinary\logic\visual\transform\info\TransformInfoHttpInterface {
    public $storeFrontInterface = null;
    public static $jci_TransformInfoBasic = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoBasic) {
            return;
        }
        self::$jci_TransformInfoBasic = true;
    }

    public function initFields_TransformInfoBasic() {
        return $this;
    }
    public function jinit_TransformInfoBasic_3($storeFrontInterface, $propertiesHashMap, $pageContext) {
        $this->jinit_AbContext_2($propertiesHashMap, $pageContext);
        $this->initFields_TransformInfoBasic();
        $this->storeFrontInterface = $storeFrontInterface;
        return $this;
    }
    public function getStoreName_0() {
        return $this->storeFrontInterface->getName_0();
    }
    public function log_0() {
        return $this->commonStrings->NOT_IMPLEMENTED;
    }
    public function override_1($hashMap) {
    }
    public function getName_0() {
        return null;
    }
    public function getObjectFile_0() {
        return null;
    }
    public function getObject_0() {
        return null;
    }
    public function getObjectConfigInterface_0() {
        return null;
    }
    public function setObjectConfigInterface_1($transformInfoObjectConfigInterface) {
    }
    public function getTemplateFilePath_0() {
        return null;
    }
    public function getTemplateFile_0() {
        return null;
    }
    public function getTemplate_0() {
        return null;
    }
    public function getDataFilePath_0() {
        return null;
    }
    public function getDataFile_0() {
        return null;
    }
    public function getDataDocument_0() {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function setName_1($value) {
    }
    public function setStoreName_1($value) {
    }
    public function setObjectFile_1($value) {
    }
    public function setObject_1($anyType) {
    }
    public function setObjectConfigFile_1($value) {
    }
    public function setTemplateFile_1($value) {
    }
    public function setTemplate_1($value) {
    }
    public function setDataFile_1($value) {
    }
    public function setData_1($value) {
    }
    public function setChild_0() {
    }
    public function isChild_0() {
        return true;
    }
    public function getImportUriPath_0() {
        return null;
    }
    public function setImportUriPath_1($importUriPath) {
    }
    public function getKey_0() {
        return null;
    }
    public function toVector_0() {
        return null;
    }
    public function toHashMap_0() {
        return null;
    }
    public function getWeblisketSession_0() {
        return parent::getWeblisketSession_0();
    }
    public function getPageContext_0() {
        return parent::getPageContext_0();
    }
    public function getPropertiesHashMap_0() {
        return parent::getPropertiesHashMap_0();
    }
}

\org\allbinary\logic\visual\transform\info\TransformInfoBasic::jclinit();

