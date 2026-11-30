<?php
// Generated Code Do Not Modify
namespace views\generic\advertisement\area;

class AdvertisementAreaView extends \views\business\context\modules\storefront\HttpStoreComponentView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $advertisementAreaName = null;
    public static $jci_AdvertisementAreaView = false;

    public static function jclinit() {
        if (self::$jci_AdvertisementAreaView) {
            return;
        }
        self::$jci_AdvertisementAreaView = true;
    }

    public function initFields_AdvertisementAreaView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_AdvertisementAreaView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_AdvertisementAreaView();
        $this->advertisementAreaName = $this->getPropertiesHashMap_0()->get_1(\org\allbinary\business\advertisement\area\AdvertisementAreaData::getInstance_0()->NAME);
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            $advertisementAreasEntityInterface = \org\allbinary\data\tables\advertisement\areas\AdvertisementAreasEntityFactory::getInstance_0();
            $advertisementAreaInterface = $advertisementAreasEntityInterface->get_2($this->getTransformInfoInterface_0()->getStoreName_0(), $this->advertisementAreaName);
            return null;
        } catch (\Throwable $jxN70471) {
            $jcN70471 = \JR::caught($jxN70471);
            if (($jcN70471 instanceof \java\lang\Exception)) {
                $e = $jcN70471;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70471;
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
        } catch (\Throwable $jxN70902) {
            $jcN70902 = \JR::caught($jxN70902);
            if (($jcN70902 instanceof \java\lang\Exception)) {
                $e = $jcN70902;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70902;
            }
        }
    }
}

\views\generic\advertisement\area\AdvertisementAreaView::jclinit();

