<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\transform\template;

class TransformTemplateFactory extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_TransformTemplateFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TransformTemplateFactory) {
            return;
        }
        self::$jci_TransformTemplateFactory = true;
        self::$instance = (new \org\allbinary\logic\visual\transform\template\TransformTemplateFactory())->jinit_TransformTemplateFactory_0();
    }

    public function initFields_TransformTemplateFactory() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_TransformTemplateFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TransformTemplateFactory();
        return $this;
    }
    public function getInstance_4($abeClientInformation, $templateName, $propertiesHashMap, $pageContext) {
        try {
            $transformInfoEntity = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0();
            $transformInfoInterface = $transformInfoEntity->get_3($templateName, $propertiesHashMap, $pageContext);
            return \org\allbinary\logic\visual\transform\info\TransformInfoObjectFactory::getInstance_0()->getInstance_2($abeClientInformation, $transformInfoInterface);
        } catch (\Throwable $jxN72695) {
            $jcN72695 = \JR::caught($jxN72695);
            if (($jcN72695 instanceof \java\lang\Exception)) {
                $e = $jcN72695;
            $error = 'Failed To Get Instance';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERFACTORYERROR)) {
                $this->logUtil->put_4(((\JR::s($error) . \JR::s($templateName)) . '->TemplateFactory'), $this, 'getInstance(viewName, HashMap, PageContext)', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN72695;
            }
        }
    }
}

\org\allbinary\logic\visual\transform\template\TransformTemplateFactory::jclinit();

