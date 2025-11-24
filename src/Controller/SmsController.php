<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Service\SmsGenerator;

use Symfony\Component\HttpFoundation\Request;

class SmsController extends AbstractController
{
    #[Route('/sms', name: 'app_sms')]
    public function index(): Response
    {
        return $this->render('sms/index.html.twig',['smsSent'=>false]);
    }
    #[Route('/sendSms', name: 'send_sms', methods:'POST')]
    public function sendSms(Request $request, SmsGenerator $smsGenerator): Response
    {
       
        $number=$request->request->get('number');
        $name=$request->request->get('name');
        $smsGenerator->sendSms($number, $name);
        $number_test=$_ENV['twilio_from_number'];
        // $smsGenerator->sendSms($request->request->get('number'), $request->request->get('name'));




        return $this->render('sms/index.html.twig', ['smsSent'=>true]);
    }
}
