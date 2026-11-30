<?php
// Generated Code Do Not Modify
namespace tags\workflow\processing\basic;

class BasicWorkFlowTag extends \tags\StoreWorkFlowTag {
    public $logUtil = null;
    public static $jci_BasicWorkFlowTag = false;

    public static function jclinit() {
        if (self::$jci_BasicWorkFlowTag) {
            return;
        }
        self::$jci_BasicWorkFlowTag = true;
    }

    public function initFields_BasicWorkFlowTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_BasicWorkFlowTag_0() {
        $this->jinit_StoreWorkFlowTag_0();
        $this->initFields_BasicWorkFlowTag();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function doStartTag_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
                $this->logUtil->putF_3($this->commonStrings->START, $this, $this->tagStrings->DO_START_TAG);
            }
            $this->getPropertiesHashMap_0()->put_2(\org\allbinary\business\DynamicObjectData::$NAME, 'workflows.template.data.BasicStoreWorkFlow');
            return parent::doStartTag_0();
        } catch (\Throwable $jxN68708) {
            $jcN68708 = \JR::caught($jxN68708);
            if (($jcN68708 instanceof \java\lang\Exception)) {
                $e = $jcN68708;
            \org\allbinary\logic\communication\http\request\AbResponseHandler::sendJspTagRedirect_2($this->pageContext, $e);
            return static::$SKIP_BODY;
            } else {
                throw $jxN68708;
            }
        }
    }
}

\tags\workflow\processing\basic\BasicWorkFlowTag::jclinit();

