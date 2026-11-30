<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request;

class NameSpaceRequestParam extends \java\lang\Object_ {
    public $logUtil = null;
    public $nameSpaceVector = null;
    public $nameSpacePropertiesHashMap = null;
    public $value = null;
    public static $jci_NameSpaceRequestParam = false;

    public static function jclinit() {
        if (self::$jci_NameSpaceRequestParam) {
            return;
        }
        self::$jci_NameSpaceRequestParam = true;
    }

    public function initFields_NameSpaceRequestParam() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NameSpaceRequestParam_2($nameSpace, $value) {
        $this->jinit_Object_0();
        $this->initFields_NameSpaceRequestParam();
        $this->nameSpaceVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $this->nameSpacePropertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $this->value = $value;
        $beginIndex = \JS::indexOf_1($nameSpace, \org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$NAME);
        if (($beginIndex < 0)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Not a NameSpaceRequest'));
        }
        $packages = \JS::substring_1($nameSpace, \JR::i32(\JR::i32($beginIndex + \JS::length_0(\org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$NAME)) + \JS::length_0(\org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$SEP)));
        $sepTokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$SEP);
        $nameSpaceWithPropertiesVector = $sepTokenizer->getTokensFromString_2($packages, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(("\nSep Tokens: " . \JR::s($nameSpaceWithPropertiesVector->toString_0())), $this, 'NameSpaceRequestParam()');
        }
        $nameSpaceAndPropertiesTokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$PROPERTIES);
        $packageIndex = 0;
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $index = 0;
        $size = $nameSpaceWithPropertiesVector->size_0();
        while (($index < $size)) {
            $nameSpaceWithProperties = $nameSpaceWithPropertiesVector->get_1(\JR::postInc($index, +1, 'INT'));
            $list->clear_0();
            $nameSpaceAndPropertiesVector = $nameSpaceAndPropertiesTokenizer->getTokensFromString_2($nameSpaceWithProperties, $list);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                $this->logUtil->putF_3(("\nPackageName and PackageName Properties Tokens: " . \JR::s($nameSpaceAndPropertiesVector->toString_0())), $this, 'NameSpaceRequestParam()');
            }
            if (($nameSpaceAndPropertiesVector->size_0() > 0)) {
                $packageName = $nameSpaceAndPropertiesVector->get_1(0);
                if (($packageName === null)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Package Name Is Null'));
                }
                $this->nameSpaceVector->add_1($packageName);
                if (($nameSpaceAndPropertiesVector->size_0() > 1)) {
                    $properties = $nameSpaceAndPropertiesVector->get_1(1);
                    $packagePropertiesHashMap = $this->generatePackagePropertiesHashMap_1($properties);
                    $this->nameSpacePropertiesHashMap->put_2(\java\lang\Integer::toString_1($packageIndex), $packagePropertiesHashMap);
                }
                $packageIndex = \JR::i32($packageIndex + 1);
            }
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(('NameSpace: ' . \JR::s($this->nameSpaceVector->toString_0())), $this, 'NameSpaceRequestParam()');
        }
        return $this;
    }
    public function getPackages_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(('NameSpace: ' . \JR::s($this->nameSpaceVector->toString_0())), $this, 'getPackages()');
        }
        return $this->nameSpaceVector;
    }
    public function getPackageProperties_1($packageIndex) {
        $packagePropertiesHashMap = $this->nameSpacePropertiesHashMap->get_1(\java\lang\Integer::toString_1($packageIndex));
        if (($packagePropertiesHashMap === null)) {
            $packagePropertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(('Package Properties: ' . \JR::s($packagePropertiesHashMap->toString_0())), $this, 'getPackagesProperties()');
        }
        return $packagePropertiesHashMap;
    }
    public function getValue_0() {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(("\nValue: " . \JR::s($this->value)), $this, 'getValue()');
        }
        return $this->value;
    }
    public function generatePackagePropertiesHashMap_1($properties) {
        $propertiesTokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$PROPERTIESSEPARATOR);
        $packagePropertiesHashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $propertyVector = $propertiesTokenizer->getTokensFromString_2($properties, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0());
        $list = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $propertyTokenizer = (new \org\allbinary\logic\string\tokens\Tokenizer())->jinit_Tokenizer_1(\org\allbinary\logic\visual\dhtml\html\name\HtmlNameMathData::getInstance_0()->EQUALS);
        $index = 0;
        $size = $propertyVector->size_0();
        while (($index < $size)) {
            $property = $propertyVector->get_1($index);
            $list->clear_0();
            $propertyNameValueVector = $propertyTokenizer->getTokensFromString_2($property, $list);
            $index2 = 0;
            while (($index2 < $propertyNameValueVector->size_0())) {
                $propertyName = $propertyNameValueVector->get_1(\JR::postInc($index2, +1, 'INT'));
                if (($propertyNameValueVector->size_0() > 1)) {
                    $propertyValue = $propertyNameValueVector->get_1(\JR::postInc($index2, +1, 'INT'));
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                        $this->logUtil->putF_3(((("\nProperty Name: " . \JR::s($propertyName)) . "\nProperty Value: ") . \JR::s($propertyValue)), $this, 'generatePackagePropertiesHashMap()');
                    }
                    $packagePropertiesHashMap->put_2($propertyName, $propertyValue);
                } else {
                    $packagePropertiesHashMap->put_2($propertyName, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
                }
            }
        }
        return $packagePropertiesHashMap;
    }
}

\org\allbinary\logic\communication\http\request\NameSpaceRequestParam::jclinit();

