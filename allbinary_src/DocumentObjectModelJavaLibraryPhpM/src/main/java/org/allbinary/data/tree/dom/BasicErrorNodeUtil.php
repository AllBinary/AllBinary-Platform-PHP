<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tree\dom;

class BasicErrorNodeUtil extends \java\lang\Object_ {
    public static $jci_BasicErrorNodeUtil = false;

    public static function jclinit() {
        if (self::$jci_BasicErrorNodeUtil) {
            return;
        }
        self::$jci_BasicErrorNodeUtil = true;
    }

    public function initFields_BasicErrorNodeUtil() {
        return $this;
    }
    public function jinit_BasicErrorNodeUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_BasicErrorNodeUtil();
        return $this;
    }
    public static function get_2($document, $errorText) {
        try {
            $node = $document->createElement_1(\org\allbinary\business\error\ErrorData::getInstance_0()->NAME);
            $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, \org\allbinary\business\error\ErrorData::getInstance_0()->TEXT, $errorText));
            return $node;
        } catch (\Throwable $jxN66903) {
            $jcN66903 = \JR::caught($jxN66903);
            if (($jcN66903 instanceof \java\lang\Exception)) {
                $e = $jcN66903;
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Error Node Creation Failure'));
            } else {
                throw $jxN66903;
            }
        }
    }
}

\org\allbinary\data\tree\dom\BasicErrorNodeUtil::jclinit();

