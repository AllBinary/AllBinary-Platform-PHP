<?php
// Generated Code Do Not Modify
namespace views\admin\user;

class UsersView extends \views\business\context\HttpContextView implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $userVector = null;
    public static $jci_UsersView = false;

    public static function jclinit() {
        if (self::$jci_UsersView) {
            return;
        }
        self::$jci_UsersView = true;
    }

    public function initFields_UsersView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_UsersView_1($transformInfoInterface) {
        $this->jinit_HttpContextView_1($transformInfoInterface);
        $this->initFields_UsersView();
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            $usersNode = $document->createElement_1(\org\allbinary\business\user\UsersData::$NAME);
            $size = $this->userVector->size_0();
            $index = 0;
            for (; ($index < $size); $index = \JR::i32($index + 1)) {
                $userInterface = $this->userVector->get_1($index);
                if (($userInterface !== null)) {
                    $node = (new \org\allbinary\business\user\UserDomNode())->jinit_UserDomNode_1($userInterface)->toXmlNode_1($document);
                    $usersNode->appendChild_1($node);
                } else {
                    $this->logUtil->putF_3('UserHelper', $this, 'toXmlNode');
                }
            }
            return $usersNode;
        } catch (\Throwable $jxN73376) {
            $jcN73376 = \JR::caught($jxN73376);
            if (($jcN73376 instanceof \java\lang\Exception)) {
                $e = $jcN73376;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->XSLLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            return null;
            } else {
                throw $jxN73376;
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
        } catch (\Throwable $jxN74087) {
            $jcN74087 = \JR::caught($jxN74087);
            if (($jcN74087 instanceof \java\lang\Exception)) {
                $e = $jcN74087;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'view()', $e);
            }
            throw \JR::t($e);
            } else {
                throw $jxN74087;
            }
        }
    }
}

\views\admin\user\UsersView::jclinit();

