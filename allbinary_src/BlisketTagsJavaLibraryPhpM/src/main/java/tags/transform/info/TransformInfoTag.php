<?php
// Generated Code Do Not Modify
namespace tags\transform\info;

class TransformInfoTag extends \tags\ModifyTag {
    public $logUtil = null;
    public $name = null;
    public $storeName = null;
    public $objectFile = null;
    public $anyType = null;
    public $objectConfigFile = null;
    public $objectConfig = null;
    public $templateFile = null;
    public $template = null;
    public $dataFile = null;
    public $data = null;
    public $type = null;
    public static $jci_TransformInfoTag = false;

    public static function jclinit() {
        if (self::$jci_TransformInfoTag) {
            return;
        }
        self::$jci_TransformInfoTag = true;
    }

    public function initFields_TransformInfoTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_TransformInfoTag_0() {
        $this->jinit_ModifyTag_1((new \taghelpers\transform\info\TransformInfoRequestHelperFactory())->jinit_TransformInfoRequestHelperFactory_0());
        $this->initFields_TransformInfoTag();
        return $this;
    }
    public function jinit_TransformInfoTag_1($tagHelperFactoryInterface) {
        $this->jinit_ModifyTag_1($tagHelperFactoryInterface);
        $this->initFields_TransformInfoTag();
        return $this;
    }
    public function setName_1($value) {
        $this->name = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->NAME, $this->name);
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
    }
    public function setObjectFile_1($value) {
        $this->objectFile = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->OBJECTFILENAME, $this->objectFile);
    }
    public function setObject_1($value) {
        $this->anyType = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->OBJECT, $this->anyType);
    }
    public function setTemplateFile_1($value) {
        $this->templateFile = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->TEMPLATEFILENAME, $this->templateFile);
    }
    public function setTemplate_1($value) {
        $this->template = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->TEMPLATE, $this->template);
    }
    public function setDataFile_1($value) {
        $this->dataFile = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->DATAFILENAME, $this->dataFile);
    }
    public function setData_1($value) {
        $this->data = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->DATA, $this->data);
    }
    public function setObjectConfigFile_1($value) {
        $this->objectConfigFile = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->OBJECTCONFIGFILENAME, $this->objectConfigFile);
    }
    public function setObjectConfig_1($value) {
        $this->objectConfig = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\visual\transform\info\TransformInfoData::getInstance_0()->OBJECTCONFIG, $this->objectConfig);
    }
    public function setType_1($value) {
        $this->type = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\io\OutputTypeData::getInstance_0()->NAME, $this->type);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3(('TransformInfoTag type set: ' . \JR::s($this->type)), $this, 'setType');
        }
    }
    public function getName_0() {
        return $this->name;
    }
    public function getObjectFile_0() {
        return $this->objectFile;
    }
    public function doStartTag_0() {
        try {
            return parent::doStartTag_0();
        } catch (\Throwable $jxN71306) {
            $jcN71306 = \JR::caught($jxN71306);
            if (($jcN71306 instanceof \java\lang\Exception)) {
                $e = $jcN71306;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN71306;
            }
        }
    }
}

\tags\transform\info\TransformInfoTag::jclinit();

