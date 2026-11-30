<?php
// Generated Code Do Not Modify
namespace tags;

class StoreValidationTransformTag extends \tags\ValidationTransformTag {
    public $logUtil = null;
    public $storeName = null;
    public static $jci_StoreValidationTransformTag = false;

    public static function jclinit() {
        if (self::$jci_StoreValidationTransformTag) {
            return;
        }
        self::$jci_StoreValidationTransformTag = true;
    }

    public function initFields_StoreValidationTransformTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreValidationTransformTag_0() {
        $this->jinit_ValidationTransformTag_0();
        $this->initFields_StoreValidationTransformTag();
        return $this;
    }
    public function setStoreName_1($value) {
        $this->storeName = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $this->storeName);
    }
    public function doStartTag_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $this->logUtil->putF_3('Tag Start', $this, $this->tagStrings->DO_START_TAG);
            }
            return parent::doStartTag_0();
        } catch (\Throwable $jxN69160) {
            $jcN69160 = \JR::caught($jxN69160);
            if (($jcN69160 instanceof \java\lang\Exception)) {
                $e = $jcN69160;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN69160;
            }
        }
    }
}

\tags\StoreValidationTransformTag::jclinit();

