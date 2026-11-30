<?php
// Generated Code Do Not Modify
namespace views\admin\storefront;

class StoreFrontComponent extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public $newStoreFrontInterface = null;
    public static $jci_StoreFrontComponent = false;

    public static function jclinit() {
        if (self::$jci_StoreFrontComponent) {
            return;
        }
        self::$jci_StoreFrontComponent = true;
    }

    public function initFields_StoreFrontComponent() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_StoreFrontComponent_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_StoreFrontComponent();
        $this->newStoreFrontInterface = (new \org\allbinary\business\context\modules\storefront\StoreFront())->jinit_StoreFront_1($this->getPageContext_0()->getRequest_0());
        if (($this->newStoreFrontInterface->getName_0() === null)) {
            $this->newStoreFrontInterface->setName_1($this->getWeblisketSession_0()->getStoreName_0());
        }
        return $this;
    }
    public function view_0() {
        try {
            return parent::view_0();
        } catch (\Throwable $jxN71119) {
            $jcN71119 = \JR::caught($jxN71119);
            if (($jcN71119 instanceof \java\lang\Exception)) {
                $e = $jcN71119;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN71119;
            }
        }
    }
}

\views\admin\storefront\StoreFrontComponent::jclinit();

