<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation\image;

class ImageArrayRotationAnimationPool extends \org\allbinary\logic\util\cache\BasicArrayListResetablePool {
    public static $jci_ImageArrayRotationAnimationPool = false;
    public static $IMAGE_ROTATION_ANIMATION_POOL = null;

    public static function jclinit() {
        if (self::$jci_ImageArrayRotationAnimationPool) {
            return;
        }
        self::$jci_ImageArrayRotationAnimationPool = true;
        self::$IMAGE_ROTATION_ANIMATION_POOL = (new \org\allbinary\animation\image\ImageArrayRotationAnimationPool())->jinit_ImageArrayRotationAnimationPool_1((new \org\allbinary\animation\image\ImageArrayRotationAnimationCacheableInterfaceFactory())->jinit_ImageArrayRotationAnimationCacheableInterfaceFactory_0());
    }

    public function initFields_ImageArrayRotationAnimationPool() {
        return $this;
    }
    public function jinit_ImageArrayRotationAnimationPool_1($cacheableInterfaceFactoryInterface) {
        $this->jinit_BasicArrayListResetablePool_1($cacheableInterfaceFactoryInterface);
        $this->initFields_ImageArrayRotationAnimationPool();
        return $this;
    }
    public static function getInstance_0() {
        return self::$IMAGE_ROTATION_ANIMATION_POOL;
    }
    public function remove_1($key) {
        $cacheableInterface = parent::remove_1($key);
        $allBinaryImageRotationAnimationInfo = $key;
        $imageArrayRotationAnimationCacheable = ($cacheableInterface);
        $imageArrayRotationAnimationCacheable->setImageArray_1($allBinaryImageRotationAnimationInfo->getImageArray_0());
        return $cacheableInterface;
    }
}

\org\allbinary\animation\image\ImageArrayRotationAnimationPool::jclinit();

