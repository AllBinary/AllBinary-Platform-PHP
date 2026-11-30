<?php
// Generated Code Do Not Modify
namespace admin\taghelpers;

class CategoryRequestHelper extends \admin\taghelpers\ModifyTable {
    public $logUtil = null;
    public $pageContext = null;
    public $hashMap = null;
    public $request = null;
    public $categoryLoaderInterface = null;
    public $categoryInterface = null;
    public $childCategoryInterface = null;
    public $transformInfoInterface = null;
    public static $jci_CategoryRequestHelper = false;
    public static $categoryRequest = null;

    public static function jclinit() {
        if (self::$jci_CategoryRequestHelper) {
            return;
        }
        self::$jci_CategoryRequestHelper = true;
        self::$categoryRequest = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('<')->append_1(\org\allbinary\business\category\CategoryData::getInstance_0()->REQUEST)->append_1('>')->toString_0();
    }

    public function initFields_CategoryRequestHelper() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_CategoryRequestHelper_2($hashMap, $pageContext) {
        $this->jinit_ModifyTable_0();
        $this->initFields_CategoryRequestHelper();
        try {
            $this->request = $pageContext->getRequest_0();
            $this->pageContext = $pageContext;
            $this->hashMap = $hashMap;
            $this->getXmlData_0();
        } catch (\Throwable $jxN73337) {
            $jcN73337 = \JR::caught($jxN73337);
            if (($jcN73337 instanceof \java\lang\Exception)) {
                $e = $jcN73337;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'CategoryRequestHelper()', $e);
            }
            } else {
                throw $jxN73337;
            }
        }
        return $this;
    }
    public function getXmlData_0() {
        try {
            $map = $this->request->getParameterMap_0();
            $categoryData = \org\allbinary\business\category\CategoryData::getInstance_0();
            $keys = $map->keySet_0();
            $keyArray = $keys->toArray_0();
            $size = \count($keyArray);
            if (($size > 0)) {
                $xmlRequest = $keyArray[0];
                $index = 1;
                while ((($index < $size) && (!\JS::startsWith_1($xmlRequest, self::$categoryRequest)))) {
                    $xmlRequest = $keyArray[$index];
                    if (\JS::startsWith_1($xmlRequest, self::$categoryRequest)) {
                        break;
                    }
                }
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                    $this->logUtil->putF_3($xmlRequest, $this, 'getXmlData()');
                }
                $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1($xmlRequest);
                $requestNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($categoryData->REQUEST, $document->getChildNodes_0());
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                    $this->logUtil->putF_3(\org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document), $this, 'getXmlData()');
                }
                $this->setCategoryLoader_1($requestNode);
                $parentCategoryNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($categoryData->PARENT, $requestNode->getChildNodes_0());
                $categoryNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2($categoryData->NAME, $parentCategoryNode->getChildNodes_0());
                $this->categoryInterface = (new \org\allbinary\business\category\store\StoreCategoryFactory())->jinit_StoreCategoryFactory_1($this->transformInfoInterface)->getRootInstanceFromNode_1($categoryNode);
                $this->categoryInterface = $this->categoryLoaderInterface->get_1($this->categoryInterface);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                    $this->categoryInterface->log_0();
                    $this->logUtil->putF_3('Loaded Parent Category', $this, 'getXmlData()');
                }
                $childCategoryNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNodeNoThrow_2($categoryData->NAME, $requestNode->getChildNodes_0());
                if (($childCategoryNode !== null)) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                        $this->logUtil->putF_3('Loading Child Category', $this, 'getXmlData()');
                    }
                    $this->childCategoryInterface = (new \org\allbinary\business\category\store\StoreCategoryFactory())->jinit_StoreCategoryFactory_1($this->transformInfoInterface)->getInstance_1($childCategoryNode);
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPER)) {
                        $this->childCategoryInterface->log_0();
                        $this->logUtil->putF_3('Loaded Child Category', $this, 'getXmlData()');
                    }
                } else {
                    $this->childCategoryInterface = $this->categoryInterface;
                }
            }
        } catch (\Throwable $jxN73803) {
            $jcN73803 = \JR::caught($jxN73803);
            if (($jcN73803 instanceof \java\lang\Exception)) {
                $e = $jcN73803;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->TAGHELPERERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getXmlData()', $e);
            }
            } else {
                throw $jxN73803;
            }
        }
    }
    public function setCategoryLoader_1($requestNode) {
        $storeNameNode = \org\allbinary\data\tree\dom\DomSearchHelper::getNode_2(\org\allbinary\business\context\modules\storefront\StoreFrontData::getInstance_0()->NAME, $requestNode->getChildNodes_0());
        if (($storeNameNode !== null)) {
            $storeName = \org\allbinary\data\tree\dom\DomNodeHelper::getTextNodeValue_1($storeNameNode);
            if (($storeName !== null)) {
                $storeFrontInterface = \org\allbinary\business\context\modules\storefront\StoreFrontFactory::getInstance_1($storeName);
                $this->transformInfoInterface = (new \org\allbinary\logic\visual\transform\info\TransformInfoBasic())->jinit_TransformInfoBasic_3($storeFrontInterface, $this->hashMap, $this->pageContext);
                if (($this->transformInfoInterface === null)) {
                    throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('TransformInfo null'));
                }
                $storeCategoryFactory = (new \org\allbinary\business\category\store\StoreCategoryFactory())->jinit_StoreCategoryFactory_1($this->transformInfoInterface);
                $this->categoryLoaderInterface = \org\allbinary\data\tree\category\CategoryLoaderFactory::getInstance_1($storeCategoryFactory);
            } else {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1(('Store Name Error: ' . \JR::s($storeName))));
            }
        }
    }
    public function insert_0() {
        try {
            $success = 'Successfully Added the following to the Category table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('inserting', $this, 'insert()');
            }
            $this->categoryLoaderInterface->insert_2($this->categoryInterface, $this->childCategoryInterface);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'insert()');
            }
            return $success;
        } catch (\Throwable $jxN76337) {
            $jcN76337 = \JR::caught($jxN76337);
            if (($jcN76337 instanceof \java\lang\Exception)) {
                $e = $jcN76337;
            $error = 'Failed to add item to Category';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insert()', $e);
            }
            return $error;
            } else {
                throw $jxN76337;
            }
        }
    }
    public function delete_0() {
        try {
            $success = ((('Successfully Removed ' . \JR::s(\org\allbinary\business\category\CategoryData::getInstance_0()->NAME)) . '=') . \JR::str($this->childCategoryInterface->getPath_0()));
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3('Deleting', $this, 'delete()');
            }
            $this->categoryLoaderInterface->delete_2($this->categoryInterface, $this->childCategoryInterface);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'delete()');
            }
            return $success;
        } catch (\Throwable $jxN76876) {
            $jcN76876 = \JR::caught($jxN76876);
            if (($jcN76876 instanceof \java\lang\Exception)) {
                $e = $jcN76876;
            try {
                $error = ('Failed to remove category: ' . \JR::str($this->childCategoryInterface->getPath_0()));
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                    $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e);
                }
                return $error;
            } catch (\Throwable $jxN77251) {
                $jcN77251 = \JR::caught($jxN77251);
                if (($jcN77251 instanceof \java\lang\Exception)) {
                    $e2 = $jcN77251;
                $error = 'Failed to remove category and show the path of the failed category';
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                    $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'delete()', $e2);
                }
                return $error;
                } else {
                    throw $jxN77251;
                }
            }
            } else {
                throw $jxN76876;
            }
        }
    }
    public function viewCategory_0() {
        try {
            $document = (new \org\allbinary\business\category\CategoryComponent())->jinit_CategoryComponent_1($this->childCategoryInterface)->toXmlDoc_0();
            $xmlString = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($xmlString, $this, 'viewCategory()');
            }
            return $xmlString;
        } catch (\Throwable $jxN77700) {
            $jcN77700 = \JR::caught($jxN77700);
            if (($jcN77700 instanceof \java\lang\Exception)) {
                $e = $jcN77700;
            $error = 'Failed to get Category';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'viewCategory()', $e);
            }
            return $error;
            } else {
                throw $jxN77700;
            }
        }
    }
    public function viewCategories_0() {
        try {
            $success = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'viewCategories()');
            }
            return $success;
        } catch (\Throwable $jxN78168) {
            $jcN78168 = \JR::caught($jxN78168);
            if (($jcN78168 instanceof \java\lang\Exception)) {
                $e = $jcN78168;
            $error = 'Failed to view Categories table';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'viewCategories()', $e);
            }
            return $error;
            } else {
                throw $jxN78168;
            }
        }
    }
    public function update_0() {
        try {
            $success = 'New Item Successfully added';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGS)) {
                $this->logUtil->putF_3($success, $this, 'update()');
            }
            return $success;
        } catch (\Throwable $jxN78576) {
            $jcN78576 = \JR::caught($jxN78576);
            if (($jcN78576 instanceof \java\lang\Exception)) {
                $e = $jcN78576;
            $error = 'Failed to add Item';
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->SQLTAGSERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'update()', $e);
            }
            return $error;
            } else {
                throw $jxN78576;
            }
        }
    }
}

\admin\taghelpers\CategoryRequestHelper::jclinit();

