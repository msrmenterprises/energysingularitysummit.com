<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use URL;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    /**
     * Display the specified resource.
     *
     * @param  Request $request
     */
    public function upload(Request $request)
    {
        $this->validate($request, [
            'uploadfile' => 'required|',
         ]);
        $image = $request->uploadfile;  // your base64 encoded
         $image = str_replace('data:image/png;base64,', '', $image);
         $image = str_replace(' ', '+', $image);
         $imagename = time().'.'.'png'; 
         $imagepath = public_path("uploads/banner/").$imagename;
         $imageurl = URL::to('/public/uploads/banner/')."/".$imagename;
        $base=base64_decode($request['uploadfile']);
        $request->uploadfile->move(public_path('uploads/banner/'), $imagename);
         $nextDisplayOrder = ((int) DB::table('banners')->max('displayOrder')) + 1;
         $banners = DB::table('banners')->insert([
             'BannerUrl' => $imageurl,
             'displayBanner' => '1',
             'ImageAltText' => $request->altText,
             'displayOrder' => $nextDisplayOrder,
         ]);
        return "Sucessfully updated";
    }
    /**
     * Display the specified resource.
     *
     * @param  Request $request
     */
    public function uploadSpeaker(Request $request)
    {
        $this->validate($request, [
            'uploadfile' => 'required|',
         ]);
        $image = $request->uploadfile;  // your base64 encoded
         $image = str_replace('data:image/png;base64,', '', $image);
         $image = str_replace(' ', '+', $image);
         $imagename = time().'.'.'png'; 
         $imagepath = public_path("uploads/speakers/").$imagename;
         $imageurl = URL::to('/public/uploads/speakers/')."/".$imagename;
        $base=base64_decode($request['uploadfile']);
        $request->uploadfile->move(public_path('uploads/speakers/'), $imagename);
        $banners = DB::table('speakers2027')->insert(['imageUrl'=>$imageurl,'isActive'=>'1','imageAlt'=>$request->altText,'name'=>$request->name,'description'=>$request->desc,'company'=>$request->company]);
        return "Sucessfully updated";
    }

     /**
     * Display the specified resource.
     *
     * @param  Request $request
     */
    public function uploadExhibitor(Request $request)
    {
        $this->validate($request, [
            'uploadfile' => 'required|',
         ]);
        $image = $request->uploadfile;  // your base64 encoded
         $image = str_replace('data:image/png;base64,', '', $image);
         $image = str_replace(' ', '+', $image);
         $imagename = time().'.'.'png'; 
         $imagepath = public_path("uploads/exhibitor/").$imagename;
         $imageurl = URL::to('/public/uploads/exhibitor/')."/".$imagename;
        $base=base64_decode($request['uploadfile']);
        $request->uploadfile->move(public_path('uploads/exhibitor/'), $imagename);
        $banners = DB::table('exhibitors2022')->insert(['imageUrl'=>$imageurl,'isActive'=>'1','altText'=>$request->altText,'redirectUrl'=>$request->redirectUrl]);
        return "Sucessfully updated";
    }
       /**
     * Display the specified resource.
     *
     * @param  Request $request
     */
    public function uploadUtility(Request $request)
    {
        $this->validate($request, [
            'uploadfile' => 'required|',
         ]);
        $image = $request->uploadfile;  // your base64 encoded
         $image = str_replace('data:image/png;base64,', '', $image);
         $image = str_replace(' ', '+', $image);
         $imagename = time().'.'.'png'; 
         $imagepath = public_path("uploads/utility/").$imagename;
         $imageurl = URL::to('/public/uploads/utility/')."/".$imagename;
        $base=base64_decode($request['uploadfile']);
        $request->uploadfile->move(public_path('uploads/utility/'), $imagename);
        $banners = DB::table('utilityimages')->insert(['imageUrl'=>$imageurl,'isActive'=>'1','altText'=>$request->altText,'categoryId'=>$request->categoryId,'redirectUrl'=>$request->redirectUrl]);
        return "Sucessfully updated";
    }

       /**
     * Display the specified resource.
     *
     * @param  Request $request
     */
    public function uploadPartner(Request $request)
    {
        $this->validate($request, [
            'uploadfile' => 'required|',
         ]);
        $image = $request->uploadfile;  // your base64 encoded
         $image = str_replace('data:image/png;base64,', '', $image);
         $image = str_replace(' ', '+', $image);
         $imagename = time().'.'.'png'; 
         $imagepath = public_path("uploads/partner/").$imagename;
         $imageurl = URL::to('/public/uploads/partner/')."/".$imagename;
        $base=base64_decode($request['uploadfile']);
        $request->uploadfile->move(public_path('uploads/partner/'), $imagename);
        $banners = DB::table('partnerimages')->insert(['imageUrl'=>$imageurl,'isActive'=>'1','altText'=>$request->altText,'categoryId'=>$request->categoryId,'redirectUrl'=>$request->redirectUrl]);
        return "Sucessfully updated";
    }

      /**
     * Display the specified resource.
     *
     * @param  Request $request
     */
    public function removeBanner(Request $request)
    {
        $this->validate($request, [
            'bannerId' => 'required|',
         ]);
        $banners = DB::table('banners')->where('bannerId',$request->bannerId)->update(['displayBanner' => 0]);;
        return "Sucessfully updated";
    }

    /**
    * Toggle banner status between active and disabled.
    *
    * @param  Request $request
    */
    public function updateBannerStatus(Request $request)
    {
        $this->validate($request, [
            'bannerId' => 'required',
            'displayBanner' => 'required|in:0,1',
        ]);

        DB::table('banners')
            ->where('bannerId', $request->bannerId)
            ->update(['displayBanner' => (int) $request->displayBanner]);

        return redirect('/admin');
    }

    /**
    * Update a banner's homepage display order.
    *
    * @param Request $request
    */
    public function updateBannerOrder(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bannerId' => 'required|integer|exists:banners,bannerId',
            'displayOrder' => 'required|integer|min:1',
        ]);

        DB::table('banners')
            ->where('bannerId', $validated['bannerId'])
            ->update(['displayOrder' => $validated['displayOrder']]);

        return redirect()->back()->with('status', 'Banner display order updated.');
    }

    /**
    * Replace a banner image and update its alternative text.
    *
    * @param Request $request
    */
    public function updateBanner(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bannerId' => 'required|integer|exists:banners,bannerId',
            'uploadfile' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
            'altText' => 'required|string|max:100',
        ]);

        $uploadedFile = $request->file('uploadfile');
        $imageName = $uploadedFile->hashName();
        $uploadedFile->move(public_path('uploads/banner/'), $imageName);

        DB::table('banners')
            ->where('bannerId', $validated['bannerId'])
            ->update([
                'BannerUrl' => URL::to('/public/uploads/banner/' . $imageName),
                'ImageAltText' => $validated['altText'],
            ]);

        return redirect()->back()->with('status', 'Banner updated successfully.');
    }

    /**
    * Permanently delete banner record and associated file from storage.
    *
    * @param Request $request
    */
    public function deleteBannerPermanent(Request $request)
    {
        $this->validate($request, [
            'bannerId' => 'required',
        ]);

        $banner = DB::table('banners')->where('bannerId', $request->bannerId)->first();

        if ($banner && !empty($banner->BannerUrl)) {
            $candidates = [];
            $urlPath = parse_url($banner->BannerUrl, PHP_URL_PATH);

            if (!empty($urlPath)) {
                $normalizedPath = ltrim($urlPath, '/');
                if (strpos($normalizedPath, 'public/') === 0) {
                    $normalizedPath = substr($normalizedPath, 7);
                }
                $candidates[] = public_path($normalizedPath);
            }

            $candidates[] = public_path('uploads/banner/' . basename($banner->BannerUrl));
            $baseBannerDir = realpath(public_path('uploads/banner'));

            foreach (array_unique($candidates) as $filePath) {
                if (!is_string($filePath) || $filePath === '') {
                    continue;
                }

                $realFilePath = realpath($filePath);
                if ($realFilePath && $baseBannerDir && strpos($realFilePath, $baseBannerDir) === 0 && is_file($realFilePath)) {
                    @unlink($realFilePath);
                }
            }
        }

        DB::table('banners')->where('bannerId', $request->bannerId)->delete();

        return redirect('/admin')->with('status', 'Banner deleted permanently.');
    }
    
    /**
     * Display the specified resource.
     *
     * @param  Request $request
     */
    public function uploadTestimonial(Request $request)
    {
        $this->validate($request, [
            'uploadfile' => 'required|',
         ]);
        $image = $request->uploadfile;  // your base64 encoded
         $image = str_replace('data:image/png;base64,', '', $image);
         $image = str_replace(' ', '+', $image);
         $imagename = time().'.'.'png'; 
         $imagepath = public_path("uploads/testimonial/").$imagename;
         $imageurl = URL::to('/public/uploads/testimonial/')."/".$imagename;
        $base=base64_decode($request['uploadfile']);
        $request->uploadfile->move(public_path('uploads/testimonial/'), $imagename);
        $banners = DB::table('testimonial')->insert(['imageUrl'=>$imageurl,'isActive'=>'1','altText'=>$request->altText,'name'=>$request->nameC,'comapny'=>$request->company,'description'=>$request->desc]);
        return "Sucessfully updated";
    }
    
    
}
