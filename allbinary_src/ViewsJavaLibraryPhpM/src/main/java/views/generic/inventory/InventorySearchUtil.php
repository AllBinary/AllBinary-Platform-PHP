<?php
// Generated Code Do Not Modify
namespace views\generic\inventory;

class InventorySearchUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $commonPhoneStrings = null;
    public $basicItemData = null;
    public static $jci_InventorySearchUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InventorySearchUtil) {
            return;
        }
        self::$jci_InventorySearchUtil = true;
        self::$instance = (new \views\generic\inventory\InventorySearchUtil())->jinit_InventorySearchUtil_0();
    }

    public function initFields_InventorySearchUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->commonPhoneStrings = \org\allbinary\string\CommonPhoneStrings::getInstance_0();
        $this->basicItemData = \org\allbinary\business\user\commerce\inventory\item\BasicItemData::getInstance_0();
        return $this;
    }

    public function jinit_InventorySearchUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_InventorySearchUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function getBasicItemIdColumn_1($searchRequest) {
        $inventoryEntityInterface = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0();
        $storeFrontInterface = $searchRequest->getStoreFront_0();
        $inventorySearchUtil = \views\generic\inventory\InventoryColumnUtil::getInstance_0();
        $column = $inventorySearchUtil->getColumnWhereLike_3($inventoryEntityInterface, $storeFrontInterface->getCategoryPath_0(), $this->basicItemData->ID);
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRODUCTSEARCHLOGGING)) {
            $this->logUtil->putF_3(('Number Of Items Found: ' . ($column->size_0())), $this, 'search');
        }
        $subStoreVector = $storeFrontInterface->getSubStores_0();
        $size = $subStoreVector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $subStore = $subStoreVector->get_1($index);
            $substoreIdColumn = $inventorySearchUtil->getColumnWhereLike_3($inventoryEntityInterface, $subStore, $this->basicItemData->ID);
            $column->addAllList_1($substoreIdColumn);
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRODUCTSEARCHLOGGING)) {
            $this->logUtil->putF_3(('Number Of Items Found Including SubStores: ' . ($column->size_0())), $this, 'search');
        }
        return $column;
    }
    public function getNoResults_2($viewDocumentInterface, $inventoryNode) {
        $inventoryNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($viewDocumentInterface->getDoc_0(), \org\allbinary\logic\control\search\SearchData::$TOTAL_NUMBER_PAGES, $this->commonPhoneStrings->ZERO));
        $inventoryNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($viewDocumentInterface->getDoc_0(), \org\allbinary\logic\control\search\SearchData::$TOTAL_NUMBER_ITEMS, $this->commonPhoneStrings->ZERO));
        $success = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($viewDocumentInterface->getDoc_0());
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRODUCTSEARCHLOGGING)) {
            $this->logUtil->putF_3(('No Results Xml: ' . \JR::s($success)), $this, 'search');
        }
        return $success;
    }
    public function search_3($abeClientInformation, $searchRequest, $column) {
        try {
            $inventoryEntityInterface = \org\allbinary\data\tables\user\commerce\inventory\item\InventoryEntityFactory::getInstance_0()->getInventoryEntityInstance_0();
            $searchParams = $searchRequest->getParams_0();
            $startPage = \JV::intValue_0($searchParams->getStartPageInt_0());
            $endPage = \JV::intValue_0($searchParams->getEndPageInt_0());
            $pageLength = \JV::intValue_0($searchParams->getLengthInt_0());
            $savedPagesInRange = 0;
            $columnValueHashMap = $searchParams->get_0();
            $keyword = (new \org\allbinary\logic\string\regex\replace\Replace())->jinit_Replace_2('-', \org\allbinary\string\CommonSeps::getInstance_0()->SPACE)->all_1($columnValueHashMap->get_1($this->basicItemData->KEYWORDS));
            if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($keyword)) {
                return null;
            }
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            if (($startPage >= 0)) {
                if (($pageLength == 0)) {
                    $pageLength = \org\allbinary\logic\control\search\SearchData::$DEFAULT_PAGE_LENGTH;
                }
                $MAXPAGES = 100;
                $productListingPages = \JR::newArray($MAXPAGES, null);
                $documents = \JR::newArray($MAXPAGES, null);
                $inventoryNodes = \JR::newArray($MAXPAGES, null);
                $keyword = \JS::toUpperCase_0($keyword);
                $lastPage = -1;
                $numberOfResultsOnCurrentPage = 0;
                $numberOfResults = 0;
                $viewDocumentInterface = \org\allbinary\logic\visual\transform\data\TransformStoreDocumentFactory::getInstance_1($searchRequest);
                $inventoryNode = $viewDocumentInterface->getDoc_0()->createElement_1(\org\allbinary\business\user\commerce\inventory\InventoryData::$INVENTORY);
                $viewDocumentInterface->getBaseNode_0()->appendChild_1($inventoryNode);
                $inventoryNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($viewDocumentInterface->getDoc_0(), \org\allbinary\logic\control\search\SearchData::$PAGE, \JN::toString_0(\JR::box('Integer', $startPage))));
                if (($searchRequest->getFileBaseName_0() !== null)) {
                    $inventoryNode->appendChild_1($searchRequest->getFileBaseNameNode_1($viewDocumentInterface->getDoc_0()));
                }
                $currentPage = -1;
                $size = $column->size_0();
                $index = 0;
                for (; ($index < $size); $index = \JR::i32($index + 1)) {
                    $product = \JR::newString($column->get_1($index));
                    $itemInterface = $inventoryEntityInterface->getItem_1($product);
                    $keywords = $itemInterface->getKeywords_0();
                    $keywords = \JS::toUpperCase_0($keywords);
                    if ((\JS::indexOf_1($keywords, $keyword) != -1)) {
                        if (((\JR::i32($currentPage + 1) >= $startPage) && (\JR::i32($currentPage + 1) <= $endPage))) {
                            $itemNode = (new \org\allbinary\business\user\commerce\inventory\item\BasicItemView())->jinit_BasicItemView_2($itemInterface, (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0())->toXmlNode_1($viewDocumentInterface->getDoc_0());
                            $itemNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($viewDocumentInterface->getDoc_0(), \org\allbinary\business\user\commerce\inventory\basket\BasketData::$ITEMTOTALINBASKET, $this->commonPhoneStrings->ONE));
                            $inventoryNode->appendChild_1($itemNode->cloneNode_1(true));
                        }
                        $currentPage = \JR::i32((\JR::idiv((\JR::i32($numberOfResults + 1)), $pageLength)) - 1);
                        $numberOfResultsOnCurrentPage = \JR::i32($numberOfResultsOnCurrentPage + 1);
                        if (($lastPage < $currentPage)) {
                            if ((($currentPage >= $startPage) && ($currentPage <= $endPage))) {
                                $inventoryNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($viewDocumentInterface->getDoc_0(), \org\allbinary\logic\control\search\SearchData::$TOTAL_NUMBER_ITEMS_ON_THIS_PAGE, \JN::toString_0(\JR::box('Integer', $numberOfResultsOnCurrentPage))));
                                $documents[$currentPage] = $viewDocumentInterface->getDoc_0();
                                $inventoryNodes[$currentPage] = $inventoryNode;
                                $savedPagesInRange = \JR::i32($savedPagesInRange + 1);
                                $viewDocumentInterface = \org\allbinary\logic\visual\transform\data\TransformStoreDocumentFactory::getInstance_1($searchRequest);
                                $inventoryNode = $viewDocumentInterface->getDoc_0()->createElement_1(\org\allbinary\business\user\commerce\inventory\InventoryData::$INVENTORY);
                                $viewDocumentInterface->getBaseNode_0()->appendChild_1($inventoryNode);
                                $inventoryNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($viewDocumentInterface->getDoc_0(), \org\allbinary\logic\control\search\SearchData::$PAGE, \JN::toString_0(\JR::box('Integer', \JR::i32($currentPage + 1)))));
                                if (($searchRequest->getFileBaseName_0() !== null)) {
                                    $inventoryNode->appendChild_1($searchRequest->getFileBaseNameNode_1($viewDocumentInterface->getDoc_0()));
                                }
                            }
                            $lastPage = $currentPage;
                            $numberOfResultsOnCurrentPage = 0;
                        }
                        $numberOfResults = \JR::i32($numberOfResults + 1);
                        if (($lastPage >= \JR::i32($MAXPAGES - 1))) {
                            break;
                        }
                    }
                }
                if ((($numberOfResultsOnCurrentPage > 0) && (((\JR::i32($currentPage + 1) >= $startPage) && (\JR::i32($currentPage + 1) <= $endPage))))) {
                    $inventoryNode->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($viewDocumentInterface->getDoc_0(), \org\allbinary\logic\control\search\SearchData::$TOTAL_NUMBER_ITEMS_ON_THIS_PAGE, \JN::toString_0(\JR::box('Integer', \JR::i32($numberOfResultsOnCurrentPage - 1)))));
                    $documents[\JR::i32($lastPage + 1)] = $viewDocumentInterface->getDoc_0();
                    $inventoryNodes[\JR::i32($lastPage + 1)] = $inventoryNode;
                    $savedPagesInRange = \JR::i32($savedPagesInRange + 1);
                }
                if (($numberOfResultsOnCurrentPage > 0)) {
                    $lastPage = \JR::i32($lastPage + 1);
                }
                if (($endPage > \JR::i32($MAXPAGES - 1))) {
                    $endPage = \JR::i32($MAXPAGES - 1);
                }
                $index = $startPage;
                for (; ($index <= $endPage); $index = \JR::i32($index + 1)) {
                    if (($index <= $lastPage)) {
                        $tempDocument = $documents[$index];
                        $inventoryNodes[$index]->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($tempDocument, \org\allbinary\logic\control\search\SearchData::$TOTAL_NUMBER_PAGES, \JN::toString_0(\JR::box('Integer', \JR::i32($lastPage + 1)))));
                        $inventoryNodes[$index]->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_3($tempDocument, \org\allbinary\logic\control\search\SearchData::$TOTAL_NUMBER_ITEMS, \JN::toString_0(\JR::box('Integer', $numberOfResults))));
                        $pageIndex = 0;
                        for (; ($pageIndex <= $lastPage); $pageIndex = \JR::i32($pageIndex + 1)) {
                            $stringBuffer->delete_2(0, $stringBuffer->length_0());
                            $stringBuffer->append_1($searchRequest->getFileBaseName_0());
                            if (($stringBuffer->length_0() > 0)) {
                                if (($pageIndex != 0)) {
                                    $stringBuffer->append_1(\java\lang\Integer::toString_1($pageIndex));
                                }
                                $inventoryNodes[$index]->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_4($tempDocument, \org\allbinary\logic\control\search\SearchData::$PAGE_INFO, \java\lang\Integer::toString_1($pageIndex), $stringBuffer->toString_0()));
                            } else {
                                $inventoryNodes[$index]->appendChild_1(\org\allbinary\data\tree\dom\ModDomHelper::createNameValueNodes_4($tempDocument, \org\allbinary\logic\control\search\SearchData::$PAGE_INFO, \java\lang\Integer::toString_1($pageIndex), \org\allbinary\logic\control\search\SearchData::$SEARCH));
                            }
                        }
                        $success = \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($tempDocument);
                        $productListingPages[$index] = (new \org\allbinary\logic\visual\transform\StoreTransformer())->jinit_StoreTransformer_2($abeClientInformation, (new \org\allbinary\logic\visual\transform\info\TransformInfoHttpSearch())->jinit_TransformInfoHttpSearch_1($searchRequest))->translate_1($success);
                    }
                }
                if (($savedPagesInRange == 0)) {
                    $result = $this->getNoResults_2($viewDocumentInterface, $inventoryNode);
                    $productListingPages[0] = (new \org\allbinary\logic\visual\transform\StoreTransformer())->jinit_StoreTransformer_2($abeClientInformation, (new \org\allbinary\logic\visual\transform\info\TransformInfoHttpSearch())->jinit_TransformInfoHttpSearch_1($searchRequest))->translate_1($result);
                }
                return $productListingPages;
            } else {
                return null;
            }
        } catch (\Throwable $jxN78950) {
            $jcN78950 = \JR::caught($jxN78950);
            if (($jcN78950 instanceof \java\lang\Exception)) {
                $e = $jcN78950;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRODUCTSEARCHLOGGINGERROR)) {
                $this->logUtil->put_4($this->commonStrings->FAILURE, $this, 'search', $e);
            }
            return null;
            } else {
                throw $jxN78950;
            }
        }
    }
}

\views\generic\inventory\InventorySearchUtil::jclinit();

