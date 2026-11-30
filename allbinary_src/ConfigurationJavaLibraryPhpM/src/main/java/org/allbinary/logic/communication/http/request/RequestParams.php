<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request;

class RequestParams extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $map = null;
    public $KEY = null;
    public $VALUE = null;
    public static $jci_RequestParams = false;

    public static function jclinit() {
        if (self::$jci_RequestParams) {
            return;
        }
        self::$jci_RequestParams = true;
    }

    public function initFields_RequestParams() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->KEY = 'Key: ';
        $this->VALUE = ' Value: ';
        return $this;
    }
    public function jinit_RequestParams_0() {
        $this->jinit_Object_0();
        $this->initFields_RequestParams();
        $this->logUtil->putF_3('New RequestParams Size: 0', $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function jinit_RequestParams_1_HttpServletRequest($request) {
        $this->jinit_Object_0();
        $this->initFields_RequestParams();
        $this->map = $request->getParameterMap_0();
        $this->logUtil->putF_3(('RequestParams Size: ' . ($this->getMap_0()->keySet_0()->size_0())), $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function jinit_RequestParams_1_PageContext($pageContext) {
        $this->jinit_Object_0();
        $this->initFields_RequestParams();
        $this->map = $pageContext->getRequest_0()->getParameterMap_0();
        $this->logUtil->putF_3(('Request Params Size: ' . ($this->getMap_0()->keySet_0()->size_0())), $this, $this->commonStrings->CONSTRUCTOR);
        return $this;
    }
    public function setMap_1($map) {
        $this->map = $map;
    }
    public function getMap_0() {
        return $this->map;
    }
    public function toXmlNode_1($document) {
        try {
            $node = $document->createElement_1(\org\allbinary\logic\communication\http\request\RequestData::$REQUEST);
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $keys = $this->map->keySet_0();
            $keyArray = $keys->toArray_0();
            $size = \count($keyArray);
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $key = $keyArray[$i];
                $values = $this->map->get_1($key);
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1($this->KEY);
                $stringBuffer->append_1($key);
                $stringBuffer->append_1($this->VALUE);
                $stringBuffer->append_1($values[0]);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'toXmlNode(document)');
                $node->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_4($document, \org\allbinary\logic\communication\http\request\RequestData::$PARAMETER, \JR::newString($key), \JR::newString($values[0])));
            }
            return $node;
        } catch (\Throwable $jxN70103) {
            $jcN70103 = \JR::caught($jxN70103);
            if (($jcN70103 instanceof \java\lang\Exception)) {
                $e = $jcN70103;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'toXmlNode(document)', $e);
            return null;
            } else {
                throw $jxN70103;
            }
        }
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $keys = $this->map->keySet_0();
        $keyArray = $keys->toArray_0();
        $size = \count($keyArray);
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $i = 0;
        for (; ($i < $size); $i = \JR::i32($i + 1)) {
            $key = $keyArray[$i];
            $values = $this->map->get_1($key);
            $hashMap->put_2(\JR::newString($key), \JR::newString($values[0]));
        }
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1('RequestParams: ');
        $stringBuffer->append_1($this->map->toString_0());
        $stringBuffer->append_1("\ntoHashMap: ");
        $stringBuffer->append_1($hashMap->toString_0());
        $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'toHashMap()');
        return $hashMap;
    }
    public function jinit_RequestParams_1($a1) {
        if (\JR::isA($a1, 'HttpServletRequest')) {
            return $this->jinit_RequestParams_1_HttpServletRequest($a1);
        }
        if (\JR::isA($a1, 'PageContext')) {
            return $this->jinit_RequestParams_1_PageContext($a1);
        }
        return $this->jinit_RequestParams_1_HttpServletRequest($a1);
    }
}

\org\allbinary\logic\communication\http\request\RequestParams::jclinit();

