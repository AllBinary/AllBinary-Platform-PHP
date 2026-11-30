<?php
// Generated Code Do Not Modify
namespace views\business\context\modules\storefront\customizer\generic\page;

class PageView extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public static $jci_PageView = false;

    public static function jclinit() {
        if (self::$jci_PageView) {
            return;
        }
        self::$jci_PageView = true;
    }

    public function initFields_PageView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_PageView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_PageView();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $this->logUtil->putF_3(('View Name: ' . \JR::s($transformInfoInterface->getName_0())), $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function view_0() {
        try {
            return parent::view_0();
        } catch (\Throwable $jxN69647) {
            $jcN69647 = \JR::caught($jxN69647);
            if (($jcN69647 instanceof \java\lang\Exception)) {
                $e = $jcN69647;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN69647;
            }
        }
    }
}

\views\business\context\modules\storefront\customizer\generic\page\PageView::jclinit();

