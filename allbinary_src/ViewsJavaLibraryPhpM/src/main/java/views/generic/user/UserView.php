<?php
// Generated Code Do Not Modify
namespace views\generic\user;

class UserView extends \views\business\context\modules\storefront\HttpStoreComponentView {
    public $logUtil = null;
    public $user = null;
    public static $jci_UserView = false;

    public static function jclinit() {
        if (self::$jci_UserView) {
            return;
        }
        self::$jci_UserView = true;
    }

    public function initFields_UserView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UserView_1($transformInfoInterface) {
        $this->jinit_HttpStoreComponentView_1($transformInfoInterface);
        $this->initFields_UserView();
        return $this;
    }
    public function addDomNodeInterfaces_0() {
        $this->addDomNodeInterface_1((new \org\allbinary\business\user\UserDomNode())->jinit_UserDomNode_1($this->user));
    }
    public function view_0() {
        try {
            $this->addDomNodeInterfaces_0();
            return parent::view_0();
        } catch (\Throwable $jxN70264) {
            $jcN70264 = \JR::caught($jxN70264);
            if (($jcN70264 instanceof \java\lang\Exception)) {
                $e = $jcN70264;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN70264;
            }
        }
    }
}

\views\generic\user\UserView::jclinit();

