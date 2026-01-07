<?php

namespace App\helpers;

class Image{
   
	public $image;
	public $image_type;

	public function __construct($image, $imageType, $fileName)
	{
		$this->image = $image;
		$this->imageType = $imageType;
		$this->fileName = $fileName;
	}

	public function save($fileName = null, $compression = 75, $permissions = null) {

		if(!$fileName) $fileName = $this->fileName;
		
		if ($this->imageType == IMAGETYPE_JPEG) {
			imagejpeg($this->image, $fileName, $compression);
		} elseif ($this->imageType == IMAGETYPE_GIF) {
			imagegif($this->image, $fileName);
		} elseif ($this->imageType == IMAGETYPE_PNG) {
			imagepng($this->image, $fileName);
		}

		if ($permissions != null) {
			chmod($fileName,$permissions);
		}
	}

	public function getWidth() {
		return imagesx($this->image);
	}

	public function getHeight() {
		return imagesy($this->image);
	}

	public function resizeToHeight($height) {
		$ratio = $height / $this->getHeight();
		$width = round($this->getWidth() * $ratio);
		$this->resize($width,$height);
		return $this;
	}

	public function resizeToWidth($width) {
		if($this->getWidth() !== $width) {
			$ratio = $width / $this->getWidth();
			$height = round($this->getHeight() * $ratio);
			$this->resize($width,$height);
		}
		return $this;
	}
	 
	public function square($length)
	{
		$this->resize($length, $length);
	}

	public function scale($scale) {
		$width = $this->getWidth() * $scale/100;
		$height = $this->getHeight() * $scale/100;
    $this->resize($width,$height);
    return $this;
	}
   
	public function resize($width,$height) {
		$new_image = imagecreatetruecolor($width, $height);
		
		imagecolortransparent($new_image, imagecolorallocate($new_image, 0, 0, 0));
		imagealphablending($new_image, false);
		imagesavealpha($new_image, true);
		
		imagecopyresampled($new_image, $this->image, 0, 0, 0, 0, $width, $height, $this->getWidth(), $this->getHeight());
    $this->image = $new_image;   
    return $this;
	}
}

class SimpleImage {
	public static function load($fileName) {
		$imageInfo = getimagesize($fileName);
		$imageType = $imageInfo[2];

		if ($imageType == IMAGETYPE_JPEG) {
			$image = imagecreatefromjpeg($fileName);
		} elseif ($imageType == IMAGETYPE_GIF) {
		  $image = imagecreatefromgif($fileName);
		} elseif ($imageType == IMAGETYPE_PNG) {
			$image = imagecreatefrompng($fileName);
		} else {
			return  new \Exception("The file you're trying to open is not supported");
		}
		
		return new Image($image, $imageType, $fileName);
	}
}
