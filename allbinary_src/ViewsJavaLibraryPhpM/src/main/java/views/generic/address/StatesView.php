<?php
// Generated Code Do Not Modify
namespace views\generic\address;

class StatesView extends \java\lang\Object_ implements \org\allbinary\data\tree\dom\DomNodeInterface {
    public $logUtil = null;
    public $commonStrings = null;
    public static $jci_StatesView = false;

    public static function jclinit() {
        if (self::$jci_StatesView) {
            return;
        }
        self::$jci_StatesView = true;
    }

    public function initFields_StatesView() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_StatesView_0() {
        $this->jinit_Object_0();
        $this->initFields_StatesView();
        return $this;
    }
    public function toXmlNode_1($document) {
        try {
            $node = $document->createElement_1(\org\allbinary\business\user\address\StreetAddressData::$STATES);
            $statesFile = ((\JR::s(\org\allbinary\globals\URLGLOBALS::getMainPath_0()) . \JR::s(\org\allbinary\globals\FREEBLISKET_PATH_GLOBALS::getInstance_0()->LINEDATAPATH)) . 'states.txt');
            $lineReader = (new \org\allbinary\logic\io\LineReader())->jinit_LineReader_1($statesFile);
            while ($lineReader->hasNext_0()) {
                $option = $lineReader->next_0();
                $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\user\address\StreetAddressData::$STATE, $option));
            }
            return $node;
        } catch (\Throwable $jxN70180) {
            $jcN70180 = \JR::caught($jxN70180);
            if (($jcN70180 instanceof \java\lang\Exception)) {
                $e = $jcN70180;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'toXmlNode', $e);
            }
            return null;
            } else {
                throw $jxN70180;
            }
        }
    }
}

\views\generic\address\StatesView::jclinit();

