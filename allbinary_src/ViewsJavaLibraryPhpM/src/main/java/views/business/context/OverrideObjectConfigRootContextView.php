<?php
// Generated Code Do Not Modify
namespace views\business\context;

class OverrideObjectConfigRootContextView extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public static $jci_OverrideObjectConfigRootContextView = false;

    public static function jclinit() {
        if (self::$jci_OverrideObjectConfigRootContextView) {
            return;
        }
        self::$jci_OverrideObjectConfigRootContextView = true;
    }

    public function initFields_OverrideObjectConfigRootContextView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_OverrideObjectConfigRootContextView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_OverrideObjectConfigRootContextView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, 'OverrideObjectRootContextView()');
        }
        return $this;
    }
    public function view_0() {
        try {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('View Name: ' . \JR::s($this->getTransformInfoInterface_0()->getName_0())), $this, 'view()');
            }
            $rootTransformInfoInterface = (new \org\allbinary\logic\visual\transform\info\TransformInfoHttp())->jinit_TransformInfoHttp_1($this->getTransformInfoInterface_0());
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1($this->getTransformInfoInterface_0()->getStoreName_0());
            $stringBuffer->append_1(\org\allbinary\string\CommonSeps::getInstance_0()->SPACE);
            $nameStart = $stringBuffer->toString_0();
            if ((\JS::indexOf_1($this->getTransformInfoInterface_0()->getName_0(), \org\allbinary\logic\visual\transform\info\GeneratorTransformInfoData::$NAME) > 0)) {
                $rootTransformInfoInterface->setName_1((\JR::s($nameStart) . \JR::s(\org\allbinary\logic\visual\transform\info\GeneratorTransformInfoData::$NAME)));
            } else if ((\JS::indexOf_1($this->getTransformInfoInterface_0()->getName_0(), \org\allbinary\logic\visual\transform\info\RootTransformInfoData::$NAME) > 0)) {
                $rootTransformInfoInterface->setName_1((\JR::s($nameStart) . \JR::s(\org\allbinary\logic\visual\transform\info\RootTransformInfoData::$NAME)));
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Override Currently Not Supported'));
            }
            $overrideObjectConfigDocument = $this->getTransformInfoInterface_0()->getObjectConfigInterface_0()->toXmlDoc_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Retrieved OverrideObjectConfig: ' . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($overrideObjectConfigDocument))), $this, 'view()');
            }
            $transformFactory = \org\allbinary\logic\visual\transform\TransformFactory::getInstance_0();
            $rootComponentInterface = $transformFactory->getInstance_3($this->abeClientInformation, $rootTransformInfoInterface->getName_0(), $rootTransformInfoInterface);
            $transformTemplateInterface = $rootComponentInterface;
            $componentInterface = $transformFactory->getInstance_3($this->abeClientInformation, $transformTemplateInterface->getName_0(), $rootComponentInterface->getTransformInfoInterface_0());
            $transformInfoObjectConfigInterface = \org\allbinary\logic\visual\transform\info\objectConfig\TransformInfoObjectConfigAndManipulatorFactory::getInstance_0()->getInstance_3($this->abeClientInformation, $componentInterface->getTransformInfoInterface_0(), $overrideObjectConfigDocument);
            $componentInterface->getTransformInfoInterface_0()->setObjectConfigInterface_1($transformInfoObjectConfigInterface);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
                $this->logUtil->putF_3(('Set OverrideObjectConfig: ' . \JR::s(\JV::toString_0($componentInterface->getTransformInfoInterface_0()->getObjectConfigInterface_0()))), $this, 'view()');
            }
            return $componentInterface->view_0();
        } catch (\Throwable $jxN71131) {
            $jcN71131 = \JR::caught($jxN71131);
            if (($jcN71131 instanceof \java\lang\Exception)) {
                $e = $jcN71131;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71131;
            }
        }
    }
}

\views\business\context\OverrideObjectConfigRootContextView::jclinit();

