<?php
namespace App\Http\Controllers;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
class MediaController {
public function index(){return view('admin.media',['assets'=>MediaAsset::latest()->paginate(20)]);}
private function metadata(Request $r):array{return $r->validate(['title'=>'required|string|max:120','alt'=>'nullable|string|max:255','placement'=>['required',Rule::in(['library','film','reel'])],'position'=>'required|integer|min:0|max:9999']);}
private function checkPlacement(string $kind,string $placement):void{if($kind!=='video'&&$placement!=='library')throw ValidationException::withMessages(['placement'=>'Film and reels require video.']);}
public function store(Request $r){$d=$this->metadata($r);$r->validate(['file'=>'required|file|mimes:jpeg,png,webp,mp4,webm|max:25600']);$file=$r->file('file');$kind=str_starts_with($file->getMimeType(),'video/')?'video':'image';$this->checkPlacement($kind,$d['placement']);$path=$file->store('fashion/media','public');abort_unless($path,500);MediaAsset::create($d+['path'=>$path,'kind'=>$kind,'active'=>$r->boolean('active')]);return back();}
public function update(Request $r,MediaAsset $asset){$d=$this->metadata($r);$this->checkPlacement($asset->kind,$d['placement']);$asset->update($d+['active'=>$r->boolean('active')]);return back();}
}