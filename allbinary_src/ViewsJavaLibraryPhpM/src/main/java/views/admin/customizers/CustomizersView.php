<?php
// Generated Code Do Not Modify
namespace views\admin\customizers;

class CustomizersView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public $customizersVector = null;
    public static $jci_CustomizersView = false;

    public static function jclinit() {
        if (self::$jci_CustomizersView) {
            return;
        }
        self::$jci_CustomizersView = true;
    }

    public function initFields_CustomizersView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_CustomizersView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_CustomizersView();
        $this->customizersVector = \org\allbinary\data\tables\transform\info\TransformInfoEntityBuilder::getInstance_0()->getNames_1($this->getWeblisketSession_0()->getStoreName_0());
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            $node = $document->createElement_1(\org\allbinary\logic\visual\transform\template\customizer\TransformTemplateCustomizersData::$NAME);
            $unsortedCustomizerViewVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $size = $this->customizersVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $viewName = $this->customizersVector->get_1($index);
                if (((((\JS::indexOf_1($viewName, \org\allbinary\logic\visual\transform\info\CustomizerTransformInfoData::$NAME) > 0) && (\JS::indexOf_1($viewName, \org\allbinary\globals\GLOBALS2::$EDIT) > 0)) && (\JS::indexOf_1($viewName, \org\allbinary\logic\visual\transform\template\customizer\bodies\BodyData::getInstance_0()->VIEWNAMEKEY) > 0)) && (\JS::indexOf_1($viewName, \org\allbinary\logic\visual\transform\template\customizer\widgets\title\TitleData::getInstance_0()->VIEWNAMEKEY) > 0))) {
                    $unsortedCustomizerViewVector->add_1($viewName);
                }
            }
            $objectArray = $unsortedCustomizerViewVector->toArray_0();
            \java\util\Arrays::sort_2($objectArray, (new \org\allbinary\logic\control\sort\StringComparator())->jinit_StringComparator_0());
            $index = 0;
            for (; ($index < \count($objectArray)); $index = \JR::i32($index + 1)) {
                $viewName = $objectArray[$index];
                $viewNameNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_4($document, \org\allbinary\logic\visual\transform\template\customizer\TransformTemplateCustomizerData::$NAME, $viewName, \org\allbinary\logic\visual\transform\template\util\TransformTemplateCustomizerUtil::getInstance_0()->getPageNameHack_2($viewName, $this->getWeblisketSession_0()->getStoreName_0()));
                $node->appendChild_1($viewNameNode);
            }
            return $node;
        } catch (\Throwable $jxN72983) {
            $jcN72983 = \JR::caught($jxN72983);
            if (($jcN72983 instanceof \java\lang\Exception)) {
                $e = $jcN72983;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            return null;
            } else {
                throw $jxN72983;
            }
        }
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN74291) {
            $jcN74291 = \JR::caught($jxN74291);
            if (($jcN74291 instanceof \java\lang\Exception)) {
                $e = $jcN74291;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN74291;
            }
        }
    }
}

\views\admin\customizers\CustomizersView::jclinit();

