<?php

# CodeToad
# Richie McMullen
# 2019

return [

  'client_id' => env('CT_STRAVA_CLIENT_ID', '51903'),
  'client_secret' => env('CT_STRAVA_SECRET_ID', '29b6b818a36052271690bb02d260a1dc6c9b4146'),
  'redirect_uri' => env('CT_STRAVA_REDIRECT_URI', 'http://localhost:8000/strava/callback'),

];
