<?php
// Generated Code Do Not Modify
namespace views\business\context;

class RootContextView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\logic\visual\transform\template\TransformTemplateInterface {
    public $logUtil = null;
    public static $jci_RootContextView = false;

    public static function jclinit() {
        if (self::$jci_RootContextView) {
            return;
        }
        self::$jci_RootContextView = true;
    }

    public function initFields_RootContextView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_RootContextView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_RootContextView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'RootContextView()');
        }
        return $this;
    }
    public function view_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('View Name: ' . \JR::s($this->getTransformInfoInterface_0()->getName_0())), $this, 'view()');
            }
            $viewName = $this->getName_0();
            $componentInterface = \org\allbinary\logic\visual\transform\TransformFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $viewName, $this->getTransformInfoInterface_0());
            return $componentInterface->view_0();
        } catch (\Throwable $jxN70886) {
            $jcN70886 = \JR::caught($jxN70886);
            if (($jcN70886 instanceof \java\lang\Exception)) {
                $e = $jcN70886;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70886;
            }
        }
    }
    public function getName_0() {
        try {
            $objectConfig = (new \views\business\context\modules\storefront\customizer\template\objectConfig\NoTemplateTransformInfoObjectConfig())->jinit_NoTemplateTransformInfoObjectConfig_2($this->getTransformInfoInterface_0(), $this->getTransformInfoInterface_0()->getObjectConfigInterface_0()->toXmlDoc_0());
            $componentsVector = $objectConfig->getTransforms_0();
            if (($componentsVector->size_0() == 0)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Template View Not Set - No Components'));
            }
            if (($componentsVector->size_0() > 1)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('To Many Root Template Views: ' . ($componentsVector->size_0()))));
            }
            $transformInfoInterface = $componentsVector->get_1(0);
            $viewName = $transformInfoInterface->getName_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Root Template With View Name: ' . \JR::s($viewName)), $this, 'getName()');
            }
            if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($viewName)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Template View Not Set - No View Name'));
            }
            return $viewName;
        } catch (\Throwable $jxN71373) {
            $jcN71373 = \JR::caught($jxN71373);
            if (($jcN71373 instanceof \java\lang\Exception)) {
                $e = $jcN71373;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEWERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getName()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71373;
            }
        }
    }
}

\views\business\context\RootContextView::jclinit();

