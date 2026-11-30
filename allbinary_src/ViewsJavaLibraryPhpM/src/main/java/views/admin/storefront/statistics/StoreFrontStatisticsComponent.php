<?php
// Generated Code Do Not Modify
namespace views\admin\storefront\statistics;

class StoreFrontStatisticsComponent extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public $newStoreFrontInterface = null;
    public $domNodeInterface = null;
    public static $jci_StoreFrontStatisticsComponent = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontStatisticsComponent) {
            return;
        }
        self::$jci_StoreFrontStatisticsComponent = true;
    }

    public function initFields_StoreFrontStatisticsComponent() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontStatisticsComponent_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_StoreFrontStatisticsComponent();
        $this->newStoreFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($transformInfoInterface->getStoreName_0());
        $this->domNodeInterface = (new \org\allbinary\business\context\modules\storefront\statistics\RealTimeStoreFrontStatisticsView())->jinit_RealTimeStoreFrontStatisticsView_2((new \org\allbinary\business\context\modules\storefront\statistics\RealTimeStoreFrontStatistics())->jinit_RealTimeStoreFrontStatistics_1($this->newStoreFrontInterface), $this->getWeblisketSession_0()->getRole_0());
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1($this->domNodeInterface);
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN71410) {
            $jcN71410 = \JR::caught($jxN71410);
            if (($jcN71410 instanceof \java\lang\Exception)) {
                $e = $jcN71410;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71410;
            }
        }
    }
}

\views\admin\storefront\statistics\StoreFrontStatisticsComponent::jclinit();

