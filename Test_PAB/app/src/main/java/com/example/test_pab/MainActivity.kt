package com.example.test_pab

import android.os.Bundle
import androidx.activity.ComponentActivity
import androidx.activity.compose.setContent
import androidx.activity.enableEdgeToEdge
import com.example.test_pab.ui.screens.HomeScreen
import com.example.test_pab.ui.theme.Test_PABTheme

class MainActivity : ComponentActivity() {
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        enableEdgeToEdge()
        setContent {
            Test_PABTheme(darkTheme = false) {
                HomeScreen()
            }
        }
    }
}
