<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request;

class NameSpaceRequestParams extends \org\allbinary\logic\communication\http\request\RequestParams {
    public $logUtil = null;
    public static $jci_NameSpaceRequestParams = false;

    public static function jclinit() {
        if (self::$jci_NameSpaceRequestParams) {
            return;
        }
        self::$jci_NameSpaceRequestParams = true;
    }

    public function initFields_NameSpaceRequestParams() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_NameSpaceRequestParams_0() {
        $this->jinit_RequestParams_0();
        $this->initFields_NameSpaceRequestParams();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3('Constructing empty', $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function jinit_NameSpaceRequestParams_1_HttpServletRequest($httpServletRequest) {
        $this->jinit_RequestParams_1($httpServletRequest);
        $this->initFields_NameSpaceRequestParams();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3('Constructing from HttpServletRequest', $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function jinit_NameSpaceRequestParams_1_PageContext($pageContext) {
        $this->jinit_RequestParams_1($pageContext);
        $this->initFields_NameSpaceRequestParams();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3('Constructing from PageContext', $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function createPackageNode_3($document, $packageName, $packagePropertiesHashMap) {
        $node = $document->createElement_1($packageName);
        $propertyKeySet = $packagePropertiesHashMap->keySet_0();
        $propertyKeySetArray = $propertyKeySet->toArray_0();
        $size = \count($propertyKeySetArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $propertyName = $propertyKeySetArray[$index];
            $propertyValue = $packagePropertiesHashMap->get_1($propertyName);
            $propertyNode = \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, $propertyName, $propertyValue);
            $node->appendChild_1($propertyNode);
        }
        return $node;
    }
    public function createPackageMultiNode_4($document, $nameSpaceRequestParam, $packageName, $packagePropertiesHashMap) {
        $beginIndex = \JS::indexOf_1($packageName, 91);
        $indexValue = \JS::substring_2($packageName, \JR::i32($beginIndex + 1), \JR::i32(\JS::length_0($packageName) - 1));
        $multiElementPackage = \JS::substring_2($packageName, 0, $beginIndex);
        $selectedValue = $nameSpaceRequestParam->getValue_0();
        $propertyValue = $packagePropertiesHashMap->get_1(\org\allbinary\data\tree\dom\DomData::$VALUE);
        if ((\JS::compareTo_1($propertyValue, \org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$VALUE) != 0)) {
            $selectedValue = $propertyValue;
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(((((("\nAppending Multinode Element: " . \JR::s($multiElementPackage)) . '[') . \JR::s($indexValue)) . '] ') . \JR::s($selectedValue)), $this, 'createPackageMultiNode');
        }
        $nextNode = \org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($document, $multiElementPackage, $selectedValue);
        $indexNode = \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, \org\allbinary\data\tree\dom\DomData::$INDEX, $indexValue);
        $nextNode->appendChild_1($indexNode);
        return $nextNode;
    }
    public function getRootNode_3($rootElementPackage, $packagePropertiesHashMap, $document) {
        $rootNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2($rootElementPackage, $document->getChildNodes_0());
        if (($rootNode === null)) {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                $this->logUtil->putF_3((((("\nAppending Document Root: " . "\nElementName: ") . \JR::s($rootElementPackage)) . "\nProperties: ") . \JR::s($packagePropertiesHashMap->toString_0())), $this, 'getRootNode');
            }
            $node = $this->createPackageNode_3($document, $rootElementPackage, $packagePropertiesHashMap);
            $document->appendChild_1($node);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                $this->logUtil->putF_3(("\nAppended Document Created: " . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document))), $this, 'getRootNode');
            }
            return $node;
        } else {
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                $this->logUtil->putF_3("\nUsing Existing Root Node", $this, 'getRootNode');
            }
            return $rootNode;
        }
    }
    public function addNewProperties_3($document, $node, $nextPackagePropertiesHashMap) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1("\nAdding Any New Properties: ")->append_1($nextPackagePropertiesHashMap->toString_0())->append_1("\nto node: ")->append_1($node->getNodeName_0())->toString_0(), $this, 'addNewProperties');
        }
        $propertyNameSet = $nextPackagePropertiesHashMap->keySet_0();
        $propertyNameSetArray = $propertyNameSet->toArray_0();
        $size = \count($propertyNameSetArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextPropertyName = $propertyNameSetArray[$index];
            $propertyValue = \org\allbinary\logic\string\StringUtil::getInstance_0()->getNonNull_1($nextPackagePropertiesHashMap->get_1($nextPropertyName));
            $valueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2($nextPropertyName, $node->getChildNodes_0());
            if (($valueNode !== null)) {
                $existingElementNodeTextNodeValue = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($valueNode);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3((((((((("\nIf property: \"" . \JR::s($nextPropertyName)) . " is the same as:\n") . 'Node: ') . \JR::str($node->getNodeName_0())) . ' then: ') . \JR::s($propertyValue)) . '==') . \JR::s($existingElementNodeTextNodeValue)), $this, 'addNewProperties');
                }
                if ((\JS::compareTo_1($propertyValue, $existingElementNodeTextNodeValue) != 0)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                        $this->logUtil->putF_3('At least one Property from NameSpaceRequest Package was different from Node', $this, 'addNewProperties');
                    }
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Property Modifications Should Not Occur'));
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3(((('Adding a new Property: ' . \JR::s($nextPropertyName)) . '=') . \JR::s($propertyValue)), $this, 'addNewProperties');
                }
                $newPropertyNode = \org\allbinary\data\tree\dom\ModDomHelper::createTextNode_3($document, $nextPropertyName, $propertyValue);
                $node->appendChild_1($newPropertyNode);
            }
        }
        return $node;
    }
    public function isElementValueTextNodeEqual_2($nextPackagePropertiesHashMap, $node) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(((("\nComparing the value property in: " . \JR::s($nextPackagePropertiesHashMap->toString_0())) . "\nto node child leaves of node: ") . \JR::str($node->getNodeName_0())), $this, 'isElementValueTextNodeEqual');
        }
        $propertyValue = $nextPackagePropertiesHashMap->get_1(\org\allbinary\data\tree\dom\DomData::$VALUE);
        $valueNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2(\org\allbinary\data\tree\dom\DomData::$VALUE, $node->getChildNodes_0());
        if (($valueNode !== null)) {
            $existingElementNodeTextNodeValue = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($valueNode);
            if ((\JS::compareTo_1($propertyValue, $existingElementNodeTextNodeValue) == 0)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3('Value Node is the same', $this, 'isElementValueTextNodeEqual');
                }
                return true;
            }
        } else {
            return true;
        }
        return false;
    }
    public function isElementValueTextNodeUnique_2($nextPackagePropertiesHashMap, $elementNodeVector) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3((("\nComparing Properties of: " . ($elementNodeVector->size_0())) . ' Nodes'), $this, 'isElementValueTextNodeUnique');
        }
        $size = $elementNodeVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $existingElementNode = $elementNodeVector->get_1($index);
            if ($this->isElementValueTextNodeEqual_2($nextPackagePropertiesHashMap, $existingElementNode)) {
                return $index;
            }
        }
        return -1;
    }
    public function addChildren_3($document, $rootNode, $nameSpaceRequestParam) {
        $node = $rootNode;
        $packageVector = $nameSpaceRequestParam->getPackages_0();
        $size = $packageVector->size_0();
        $index = 1;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $nextPackageName = $packageVector->get_1($index);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1("\nTrying to Add Child to Node: ")->append_1($node->getNodeName_0())->append_1("\nwith new PackageName: ")->append_1($nextPackageName)->toString_0(), $this, 'addChildren');
            }
            $nextPackagePropertiesHashMap = $nameSpaceRequestParam->getPackageProperties_1($index);
            $elementNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodesNoThrow_2($nextPackageName, $node->getChildNodes_0());
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                $this->logUtil->putF_3((("\nDocument Contains " . ($elementNodeVector->size_0())) . ' Node(s) With Same Name'), $this, 'addChildren');
            }
            $isElementValueTextNodeUniqueIndex = $this->isElementValueTextNodeUnique_2($nextPackagePropertiesHashMap, $elementNodeVector);
            if ((((($elementNodeVector->size_0() == 0) || ($isElementValueTextNodeUniqueIndex == -1))) && (!\JS::endsWith_1($nextPackageName, \org\allbinary\string\CommonSeps::getInstance_0()->BRACKET_CLOSE)))) {
                $nextNode = $this->createPackageNode_3($document, $nextPackageName, $nextPackagePropertiesHashMap);
                $node->appendChild_1($nextNode);
                $node = $nextNode;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3(("\nAppended Package: " . \JR::str($node->getNodeName_0())), $this, 'addChildren');
                    $this->logUtil->putF_3(("\nAppended Document Created: " . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document))), $this, 'addChildren');
                }
            } else if (\JS::endsWith_1($nextPackageName, \org\allbinary\string\CommonSeps::getInstance_0()->BRACKET_CLOSE)) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3('Package is MultiNode: just append', $this, 'addChildren');
                }
                $nextNode = $this->createPackageMultiNode_4($document, $nameSpaceRequestParam, $nextPackageName, $nextPackagePropertiesHashMap);
                $node->appendChild_1($nextNode);
                $node = $nextNode;
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3(("\nAppended Multinode Element: " . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document))), $this, 'addChildren');
                }
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3('Value Node already exists: Now compare (properties to leaf nodes)', $this, 'addChildren');
                }
                $nodeNameDuplicateNode = $elementNodeVector->get_1($isElementValueTextNodeUniqueIndex);
                $node = $this->addNewProperties_3($document, $nodeNameDuplicateNode, $nextPackagePropertiesHashMap);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                    $this->logUtil->putF_3("\nDuplicate Node Found: Moving to next child ^", $this, 'addChildre');
                }
            }
        }
        return $document;
    }
    public function addNameSpace_3($key, $value, $document) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('NameSpace key: ')->append_1($key)->append_1(' Value: ')->append_1($value)->toString_0(), $this, 'addNameSpace');
        }
        $nameSpaceRequestParam = (new \org\allbinary\logic\communication\http\request\NameSpaceRequestParam())->jinit_NameSpaceRequestParam_2($key, $value);
        $packageVector = $nameSpaceRequestParam->getPackages_0();
        $size = $packageVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $packageName = $packageVector->get_1($index);
            $packagePropertiesHashMap = $nameSpaceRequestParam->getPackageProperties_1($packageVector->indexOf_1($packageName));
            $rootNode = $this->getRootNode_3($packageName, $packagePropertiesHashMap, $document);
            if (($index < \JR::i32($size - 1))) {
                return $this->addChildren_3($document, $rootNode, $nameSpaceRequestParam);
            }
        }
        return $document;
    }
    public function toHashMap_0() {
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_0();
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $keys = $this->getMap_0()->keySet_0();
        $keyArray = $keys->toArray_0();
        $keySize = \count($keyArray);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(('NameSpace Request Size: ' . ($keys->size_0())), $this, 'toHashMap');
        }
        $i = 0;
        for (; ($i < $keySize); $i = \JR::i32($i + 1)) {
            $key = $keyArray[$i];
            $anyType = $this->getMap_0()->get_1($key);
            $className = \JR::getClass($anyType)->getName_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                $this->logUtil->putF_3(('Request Param Class: ' . \JR::s($className)), $this, 'toHashMap');
            }
            if (\JR::instanceOf($this->getMap_0()->get_1($key), 'String')) {
                $value = $this->getMap_0()->get_1($key);
                if ((\JS::indexOf_1($key, \org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$NAME) < 0)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                        $this->logUtil->putF_3(((('Not NameSpace key: ' . \JR::s($key)) . ' Value: ') . \JR::s($value)), $this, 'toHashMap()');
                    }
                    $hashMap->put_2(\JR::newString($key), \JR::newString($value));
                } else {
                    $document = $this->addNameSpace_3(\JR::newString($key), \JR::newString($value), $document);
                }
            } else if (($this->getMap_0()->get_1($key) instanceof \SplFixedArray)) {
                $values = $this->getMap_0()->get_1($key);
                if ((\JS::indexOf_1($key, \org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$NAME) < 0)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
                        $this->logUtil->putF_3(((('Not NameSpace key: ' . \JR::s($key)) . ' Value: ') . \JR::s($values[0])), $this, 'toHashMap()');
                    }
                    $hashMap->put_2(\JR::newString($key), \JR::newString($values[0]));
                } else {
                    $document = $this->addNameSpace_3(\JR::newString($key), \JR::newString($values[0]), $document);
                }
            }
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPREQUEST)) {
            $this->logUtil->putF_3(((((('NameSpaceRequestParams: ' . \JR::s(\JV::toString_0($this->getMap_0()))) . "\ntoHashMap(): ") . \JR::s($hashMap->toString_0())) . "\nDocument Created: ") . \JR::s(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document))), $this, 'toHashMap()');
        }
        $hashMap->put_2(\org\allbinary\logic\communication\http\request\NameSpaceRequestParamData::$DOCUMENT, $document);
        return $hashMap;
    }
    public function jinit_NameSpaceRequestParams_1($a1) {
        if (\JR::isA($a1, 'HttpServletRequest')) {
            return $this->jinit_NameSpaceRequestParams_1_HttpServletRequest($a1);
        }
        if (\JR::isA($a1, 'PageContext')) {
            return $this->jinit_NameSpaceRequestParams_1_PageContext($a1);
        }
        return $this->jinit_NameSpaceRequestParams_1_HttpServletRequest($a1);
    }
}

\org\allbinary\logic\communication\http\request\NameSpaceRequestParams::jclinit();

